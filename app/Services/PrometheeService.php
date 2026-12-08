<?php

namespace App\Services;

use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PrometheeService
{
    private const SUPPORTED_MODES = ['proposal', 'usual', 'vshape'];

    // ── Public API ──

    /**
     * Hitung PROMETHEE II untuk seluruh kecamatan dan simpan ke tabel hasil_promethee.
     *
     * @param  array<string, float>|null  $customWeights
     * @return array{results: array, count: int, preference: string, stats: array<string, array<string, mixed>>, missing_akses: array<int, string>, missing_penduduk: array<int, string>}
     */
    public function calculate(?array $customWeights = null, ?string $preference = null): array
    {
        $weights = $customWeights ?? config('promethee.weights');
        $directions = config('promethee.directions');
        $preferenceMode = $preference ?? config('promethee.preference', 'proposal');

        $this->assertValidWeights($weights, array_keys($directions));

        if (! in_array($preferenceMode, self::SUPPORTED_MODES, true)) {
            throw new \InvalidArgumentException("Fungsi preferensi '{$preferenceMode}' tidak didukung. Gunakan 'proposal', 'usual', atau 'vshape'.");
        }

        $criteriaKeys = array_keys($directions);
        $rows = $this->fetchDecisionMatrixRows();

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

        $data = $this->normalizeRows($rows);
        $stats = $this->computeDescriptiveStats($data, $criteriaKeys, $weights, $directions, $preferenceMode);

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

                    $pref = $this->evaluatePreference(
                        $diff,
                        $stats[$k]['type'],
                        $stats[$k]['q'],
                        $stats[$k]['p']
                    );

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
            'stats' => $stats,
            'missing_akses' => $missingAkses,
            'missing_penduduk' => $missingPenduduk,
        ];
    }

    /**
     * Hitung statistik deskriptif & parameter q/p (Persamaan 3.1) untuk ditampilkan di admin & Bab 4.
     *
     * @return array<string, array<string, mixed>>
     */
    public function descriptiveStats(?string $preference = null): array
    {
        $weights = config('promethee.weights');
        $directions = config('promethee.directions');
        $preferenceMode = $preference ?? config('promethee.preference', 'proposal');
        $rows = $this->fetchDecisionMatrixRows();

        if ($rows->isEmpty()) {
            return [];
        }

        return $this->computeDescriptiveStats(
            $this->normalizeRows($rows),
            array_keys($directions),
            $weights,
            $directions,
            $preferenceMode
        );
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
            'preference' => config('promethee.preference', 'proposal'),
        ];
    }

    // ── Preference Evaluation & Descriptive Statistics ──

    /**
     * Evaluasi P(d) untuk d > 0 sesuai Persamaan (2.5), (2.6), dan (2.7) Proposal Skripsi.
     */
    public function evaluatePreference(float $diff, string $type, float $q, float $p): float
    {
        if ($diff <= 0) {
            return 0.0;
        }

        return match ($type) {
            'usual' => 1.0,
            'vshape' => $p > 0 ? min(1.0, $diff / $p) : 1.0,
            'level' => $this->evaluateLevel($diff, $q, $p),
            'linear_indifference' => $this->evaluateLinearIndifference($diff, $q, $p),
            default => throw new \InvalidArgumentException("Tipe fungsi preferensi '{$type}' tidak dikenali."),
        };
    }

    private function evaluateLevel(float $diff, float $q, float $p): float
    {
        if ($diff <= $q) {
            return 0.0;
        }

        if ($diff <= $p) {
            return 0.5;
        }

        return 1.0;
    }

    private function evaluateLinearIndifference(float $diff, float $q, float $p): float
    {
        if ($diff <= $q) {
            return 0.0;
        }

        if ($diff >= $p || $p <= $q) {
            return 1.0;
        }

        return ($diff - $q) / ($p - $q);
    }

    // ── Internal Helpers ──

    private function fetchDecisionMatrixRows(): Collection
    {
        return Kecamatan::query()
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
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function normalizeRows(Collection $rows): array
    {
        return $rows->map(fn ($r) => [
            'id' => $r->id,
            'nama_kecamatan' => $r->nama_kecamatan,
            'jumlah_penduduk' => $r->jumlah_penduduk !== null ? (float) $r->jumlah_penduduk : 0.0,
            'kepadatan_penduduk' => $r->kepadatan_penduduk !== null ? (float) $r->kepadatan_penduduk : 0.0,
            'jumlah_faskes' => (float) $r->jumlah_faskes,
            'jumlah_tenaga_medis' => (float) $r->jumlah_tenaga_medis,
            'aksesibilitas' => $r->aksesibilitas !== null ? (float) $r->aksesibilitas : 0.0,
        ])->toArray();
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     * @param  array<int, string>  $criteriaKeys
     * @param  array<string, float>  $weights
     * @param  array<string, string>  $directions
     * @return array<string, array<string, mixed>>
     */
    private function computeDescriptiveStats(
        array $data,
        array $criteriaKeys,
        array $weights,
        array $directions,
        string $preferenceMode
    ): array {
        $criteriaConfig = config('promethee.criteria_preferences', []);
        $n = count($data);
        $stats = [];

        foreach ($criteriaKeys as $key) {
            $values = array_map('floatval', array_column($data, $key));
            $min = min($values);
            $max = max($values);
            $range = $max - $min;
            $mean = $n > 0 ? array_sum($values) / $n : 0.0;

            $std = 0.0;
            if ($n > 1) {
                $sumSq = array_reduce($values, fn (float $carry, float $v) => $carry + (($v - $mean) ** 2), 0.0);
                $std = sqrt($sumSq / ($n - 1));
            }

            [$type, $basis, $q, $p, $label] = $this->resolveCriterionParameters(
                $preferenceMode,
                $criteriaConfig[$key] ?? [],
                $range,
                $std
            );

            $stats[$key] = [
                'weight' => (float) ($weights[$key] ?? 0.0),
                'direction' => $directions[$key] ?? 'benefit',
                'min' => round($min, 4),
                'max' => round($max, 4),
                'mean' => round($mean, 4),
                'std' => round($std, 4),
                'range' => round($range, 4),
                'type' => $type,
                'label' => $label,
                'basis' => $basis,
                'q' => round($q, 4),
                'p' => round($p, 4),
            ];
        }

        return $stats;
    }

    /**
     * @param  array<string, mixed>  $criterionConfig
     * @return array{0: string, 1: string, 2: float, 3: float, 4: string}
     */
    private function resolveCriterionParameters(
        string $mode,
        array $criterionConfig,
        float $range,
        float $std
    ): array {
        if ($mode === 'usual') {
            return ['usual', 'tanpa ambang', 0.0, 0.0, 'Usual (Tipe I)'];
        }

        if ($mode === 'vshape') {
            return ['vshape', 'range', 0.0, $range, 'V-Shape (Tipe III)'];
        }

        $type = (string) ($criterionConfig['type'] ?? 'vshape');
        $basis = (string) ($criterionConfig['basis'] ?? 'range');
        $qRatio = (float) ($criterionConfig['q_ratio'] ?? 0.0);
        $label = (string) ($criterionConfig['label'] ?? $type);

        $p = $basis === 'std' ? $std : $range;
        $q = in_array($type, ['level', 'linear_indifference'], true) ? ($qRatio * $p) : 0.0;

        return [$type, $basis, $q, $p, $label];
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
}
