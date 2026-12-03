<?php

namespace App\Services;

use App\Models\Kecamatan;
use App\Models\HasilPromethee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PrometheeService
{
    /**
     * Hitung PROMETHEE II untuk seluruh kecamatan.
     * Mengembalikan array hasil terurut net_flow desc dan menyimpan ke DB.
     *
     * @return array{results: array, count: int}
     */
    public function calculate(): array
    {
        $weights = config('promethee.weights');
        $directions = config('promethee.directions');

        $criteriaKeys = array_keys($weights);

        // Ambil data mentah per kecamatan
        // penduduk & kepadatan dari tabel kecamatan, faskes/nakes agregasi, akses dari kriteria_penilaian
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
            ->groupBy('kecamatan.id', 'kecamatan.WADMKC', 'kecamatan.jumlah_penduduk', 'kecamatan.kepadatan_penduduk', 'kriteria_penilaian.aksesibilitas')
            ->orderBy('kecamatan.id')
            ->get();

        if ($rows->count() < 2) {
            throw new \RuntimeException('Butuh minimal 2 kecamatan dengan data untuk menghitung PROMETHEE.');
        }

        // Normalisasi null -> 0 agar tetap bisa dihitung (kecamatan tanpa akses tetap masuk perangkingan)
        $data = $rows->map(function ($r) {
            return [
                'id'                => $r->id,
                'nama_kecamatan'    => $r->nama_kecamatan,
                'jumlah_penduduk'   => $r->jumlah_penduduk !== null ? (float) $r->jumlah_penduduk : 0,
                'kepadatan_penduduk'=> $r->kepadatan_penduduk !== null ? (float) $r->kepadatan_penduduk : 0,
                'jumlah_faskes'     => (float) $r->jumlah_faskes,
                'jumlah_tenaga_medis'=> (float) $r->jumlah_tenaga_medis,
                'aksesibilitas'     => $r->aksesibilitas !== null ? (float) $r->aksesibilitas : 0,
            ];
        })->toArray();

        $n = count($data);

        // Matriks preferensi teragregasi pi(a,b)
        $pi = array_fill(0, $n, array_fill(0, $n, 0.0));

        for ($a = 0; $a < $n; $a++) {
            for ($b = 0; $b < $n; $b++) {
                if ($a === $b) continue;
                $sum = 0.0;
                foreach ($criteriaKeys as $k) {
                    $w = $weights[$k];
                    $dir = $directions[$k]; // benefit / cost
                    $valA = $data[$a][$k];
                    $valB = $data[$b][$k];

                    // Tipe I - Usual criterion
                    $pref = 0;
                    if ($dir === 'benefit') {
                        $pref = $valA > $valB ? 1 : 0;
                    } else { // cost: semakin kecil semakin baik (prioritas)
                        $pref = $valA < $valB ? 1 : 0;
                    }
                    $sum += $w * $pref;
                }
                $pi[$a][$b] = $sum;
            }
        }

        // Hitung leaving, entering, net flow
        $results = [];
        for ($a = 0; $a < $n; $a++) {
            $leaving = 0;
            $entering = 0;
            for ($b = 0; $b < $n; $b++) {
                if ($a === $b) continue;
                $leaving  += $pi[$a][$b];
                $entering += $pi[$b][$a];
            }
            $leaving  = $leaving / ($n - 1);
            $entering = $entering / ($n - 1);
            $net      = $leaving - $entering;

            $results[] = [
                'kecamatan_id'        => $data[$a]['id'],
                'nama_kecamatan'      => $data[$a]['nama_kecamatan'],
                'jumlah_penduduk'     => $data[$a]['jumlah_penduduk'],
                'kepadatan_penduduk'  => $data[$a]['kepadatan_penduduk'],
                'jumlah_faskes'       => $data[$a]['jumlah_faskes'],
                'jumlah_tenaga_medis' => $data[$a]['jumlah_tenaga_medis'],
                'aksesibilitas'       => $data[$a]['aksesibilitas'],
                'leaving_flow'        => round($leaving, 6),
                'entering_flow'       => round($entering, 6),
                'net_flow'            => round($net, 6),
            ];
        }

        // Urutkan net_flow desc untuk peringkat
        usort($results, fn ($x, $y) => $y['net_flow'] <=> $x['net_flow']);

        // Simpan ke DB dalam transaksi
        DB::transaction(function () use ($results) {
            // Pastikan tabel ada
            if (! Schema::hasTable('hasil_promethee')) {
                throw new \RuntimeException('Tabel hasil_promethee belum ada. Jalankan migrasi.');
            }
            // Hapus hasil lama lalu insert baru
            DB::table('hasil_promethee')->delete();
            foreach ($results as $idx => $r) {
                HasilPromethee::create([
                    'kecamatan_id'  => $r['kecamatan_id'],
                    'leaving_flow'  => $r['leaving_flow'],
                    'entering_flow' => $r['entering_flow'],
                    'net_flow'      => $r['net_flow'],
                    'peringkat'     => $idx + 1,
                ]);
                $results[$idx]['peringkat'] = $idx + 1;
            }
        });

        // Re-assign peringkat setelah transaksi (urutan sudah benar)
        foreach ($results as $idx => &$r) {
            $r['peringkat'] = $idx + 1;
        }

        return ['results' => $results, 'count' => $n];
    }

    /**
     * Ambil ringkasan terakhir untuk dashboard.
     */
    public function summary(): array
    {
        $total = Kecamatan::count();
        $calculated = HasilPromethee::count();
        $top = HasilPromethee::with('kecamatan')->orderBy('net_flow', 'desc')->first();
        $lastUpdate = HasilPromethee::max('updated_at');

        return [
            'total_kecamatan' => $total,
            'calculated'      => $calculated,
            'top'             => $top,
            'last_update'     => $lastUpdate,
            'is_complete'     => $calculated > 0 && $calculated === $total,
        ];
    }
}
