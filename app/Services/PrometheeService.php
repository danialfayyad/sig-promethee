<?php

namespace App\Services;

use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PrometheeService
{
    /**
     * Hitung PROMETHEE II untuk seluruh kecamatan dan simpan ke tabel hasil_promethee.
     *
     * @param  array<string, float>|null  $customWeights
     * @return array{results: array, count: int, preference: string, missing_akses: array<int, string>, missing_penduduk: array<int, string>}
     */
    public function calculate(?array $customWeights = null, ?string $preference = null): array
    {
        $weights = $customWeights ?? config('promethee.weights');
        $directions = config('promethee.directions');
        $preferenceMode = $preference ?? config('promethee.preference', 'usual');

        $this->assertValidWeights($weights, array_keys($directions));

        if (! in_array($preferenceMode, ['usual', 'vshape'], true)) {
            throw new \InvalidArgumentException("Fungsi preferensi '{$preferenceMode}' tidak didukung. Gunakan 'usual' atau 'vshape'.");
        }

        $criteriaKeys = array_keys($directions);

        // penduduk & kepadatan dari tabel kecamatan, faskes/nakes agregasi live, akses dari kriteria_penilaian
        $rows = Kecamatan::query()
            ->leftJoin('kriteria_penilaian', 'kecamatan.id', '=', 'kriteria_penilaian.kecamatan_id')
            ->leftJoin('fasilitas_kesehatan', 'kecamatan.id', '=', 'fasilitas_kesehatan.kecamatan_id')
            ->select([
                'kecamatan.id',
                'kecamatan.WADMKC as nama_kecamatan',
                'kecamatan.jumlah_penduduk',
                'kecamatan.kepadatan_penduduk',
                DB::raw('COUNT(DISTINCT fasilitas_kesehatan.id) as jumlah_faskes'),
                DB::raw('COALESCE(SUM(fasilitas_kesehatan.jumlah_tenaga_medis), 0) as jumlah_tenaga_medis'),
                'kriteria_penilaian.aksesibilitas',
            ])
            ->groupBy(
                'kecamatan.id',
                'kecamatan.WADMKC',
                'kecamatan.jumlah_penduduk',
                'kecamatan.kepadatan_penduduk',
                'kriteria_penilaian.aksesibilitas'
            )
            ->orderBy('kecamatan.id')
            ->get();

        if ($rows->count() < 2) {
            throw new \RuntimeException('Butuh minimal 2 kecamatan dengan data untuk menghitung PROMETHEE.');
        }

        $missingAkses = $rows->filter(fn ($r) => $r->aksesibilitas === null)
            ->pluck('nama_kecamatan')
            ->values()
            ->all();

        $missingPenduduk = $rows->filter(fn ($r) => $r->jumlah_penduduk === null)
            ->pluck('nama_kecamatan')
            ->values()
            ->all();

        // Normalisasi null -> 0 agar kecamatan tetap dapat diproses pada perhitungan peringkat
        $data = $rows->map(fn ($r) => [
            'id' => $r->id,
            'nama_kecamatan' => $r->nama_kecamatan,
            'jumlah_penduduk' => $r->jumlah_penduduk !== null ? (float) $r->jumlah_penduduk : 0.0,
            'kepadatan_penduduk' => $r->kepadatan_penduduk !== null ? (float) $r->kepadatan_penduduk : 0.0,
            'jumlah_faskes' => (float) $r->jumlah_faskes,
            'jumlah_tenaga_medis' => (float) $r->jumlah_tenaga_medis,
            'aksesibilitas' => $r->aksesibilitas !== null ? (float) $r->aksesibilitas : 0.0,
        ])->toArray();

        $ranges = $this->computeRanges($data, $criteriaKeys);
        $n = count($data);
        $pi = array_fill(0, $n, array_fill(0, $n, 0.0));

        for ($a = 0; $a < $n; $a++) {
            for ($b = 0; $b < $n; $b++) {
                if ($a === $b) {
                    continue;
                }

                $sum = 0.0;
                foreach ($criteriaKeys as $k) {
                    $w = (float) $weights[$k];
                    $dir = $directions[$k];
                    $valA = $data[$a][$k];
                    $valB = $data[$b][$k];

                    $diff = $dir === 'benefit' ? ($valA - $valB) : ($valB - $valA);
                    if ($diff <= 0) {
                        continue;
                    }

                    $pref = $preferenceMode === 'vshape'
                        ? ($ranges[$k] > 0 ? min(1.0, $diff / $ranges[$k]) : 0.0)
                        : 1.0;

                    $sum += $w * $pref;
                }

                $pi[$a][$b] = $sum;
            }
        }

        $results = [];
        for ($a = 0; $a < $n; $a++) {
            $leaving = 0.0;
            $entering = 0.0;

            for ($b = 0; $b < $n; $b++) {
                if ($a === $b) {
                    continue;
                }
                $leaving += $pi[$a][$b];
                $entering += $pi[$b][$a];
            }

            $leaving /= ($n - 1);
            $entering /= ($n - 1);
            $net = $leaving - $entering;

            $results[] = [
                'kecamatan_id' => $data[$a]['id'],
                'nama_kecamatan' => $data[$a]['nama_kecamatan'],
                'jumlah_penduduk' => $data[$a]['jumlah_penduduk'],
                'kepadatan_penduduk' => $data[$a]['kepadatan_penduduk'],
                'jumlah_faskes' => $data[$a]['jumlah_faskes'],
                'jumlah_tenaga_medis' => $data[$a]['jumlah_tenaga_medis'],
                'aksesibilitas' => $data[$a]['aksesibilitas'],
                'leaving_flow' => round($leaving, 6),
                'entering_flow' => round($entering, 6),
                'net_flow' => round($net, 6),
            ];
        }

        usort($results, fn ($x, $y) => $y['net_flow'] <=> $x['net_flow']);

        DB::transaction(function () use (&$results) {
            if (! Schema::hasTable('hasil_promethee')) {
                throw new \RuntimeException('Tabel hasil_promethee belum ada. Jalankan migrasi.');
            }

            DB::table('hasil_promethee')->delete();
            foreach ($results as $idx => $r) {
                $rank = $idx + 1;
                HasilPromethee::create([
                    'kecamatan_id' => $r['kecamatan_id'],
                    'leaving_flow' => $r['leaving_flow'],
                    'entering_flow' => $r['entering_flow'],
                    'net_flow' => $r['net_flow'],
                    'peringkat' => $rank,
                ]);
                $results[$idx]['peringkat'] = $rank;
            }
        });

        return [
            'results' => $results,
            'count' => $n,
            'preference' => $preferenceMode,
            'missing_akses' => $missingAkses,
            'missing_penduduk' => $missingPenduduk,
        ];
    }

    public function summary(): array
    {
        $total = Kecamatan::count();
        $calculated = HasilPromethee::count();
        $top = HasilPromethee::with('kecamatan')->orderBy('net_flow', 'desc')->first();
        $lastUpdate = HasilPromethee::max('updated_at');

        $missingAkses = Kecamatan::where(function ($query) {
            $query->doesntHave('kriteriaPenilaian')
                ->orWhereHas('kriteriaPenilaian', fn ($q) => $q->whereNull('aksesibilitas'));
        })->orderBy('WADMKC')->pluck('WADMKC')->all();

        $missingPenduduk = Kecamatan::whereNull('jumlah_penduduk')
            ->orderBy('WADMKC')
            ->pluck('WADMKC')
            ->all();

        return [
            'total_kecamatan' => $total,
            'calculated' => $calculated,
            'top' => $top,
            'last_update' => $lastUpdate,
            'is_complete' => $calculated > 0 && $calculated === $total,
            'missing_akses' => $missingAkses,
            'missing_penduduk' => $missingPenduduk,
            'preference' => config('promethee.preference', 'usual'),
        ];
    }

    /**
     * @param  array<string, float>  $weights
     * @param  array<int, string>  $expectedKeys
     */
    private function assertValidWeights(array $weights, array $expectedKeys): void
    {
        foreach ($expectedKeys as $key) {
            if (! array_key_exists($key, $weights) || ! is_numeric($weights[$key]) || (float) $weights[$key] < 0) {
                throw new \InvalidArgumentException("Bobot kriteria '{$key}' tidak valid.");
            }
        }

        $total = array_sum(array_map('floatval', $weights));
        if (abs($total - 1.0) > 0.001) {
            throw new \InvalidArgumentException('Total bobot seluruh kriteria harus bernilai 1.00 (saat ini '.number_format($total, 2).').');
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     * @param  array<int, string>  $criteriaKeys
     * @return array<string, float>
     */
    private function computeRanges(array $data, array $criteriaKeys): array
    {
        $ranges = [];
        foreach ($criteriaKeys as $key) {
            $values = array_column($data, $key);
            $ranges[$key] = (float) max($values) - (float) min($values);
        }

        return $ranges;
    }
}
