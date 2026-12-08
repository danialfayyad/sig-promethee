<?php

namespace App\Http\Controllers;

use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KecamatanController extends Controller
{
    public function show($id)
    {
        $kecamatanModel = Kecamatan::withCount('fasilitasKesehatan')
            ->withSum('fasilitasKesehatan', 'jumlah_tenaga_medis')
            ->with(['fasilitasKesehatan' => fn ($q) => $q->orderBy('jenis')->orderBy('nama_faskes')])
            ->findOrFail($id);

        $kriteria = KriteriaPenilaian::where('kecamatan_id', $id)->first();

        $hasil = Schema::hasTable('hasil_promethee')
            ? HasilPromethee::where('kecamatan_id', $id)->first()
            : null;

        $totalKecamatan = Kecamatan::count();

        $kecamatan = (object) [
            'id' => $kecamatanModel->id,
            'nama_kecamatan' => $kecamatanModel->WADMKC,
            'jumlah_penduduk' => $kecamatanModel->jumlah_penduduk ?? $kriteria->jumlah_penduduk ?? null,
            'kepadatan_penduduk' => $kecamatanModel->kepadatan_penduduk ?? $kriteria->kepadatan_penduduk ?? null,
            'jumlah_faskes' => $kecamatanModel->fasilitas_kesehatan_count,
            'jumlah_tenaga_medis' => $kecamatanModel->fasilitas_kesehatan_sum_jumlah_tenaga_medis ?? 0,
            'aksesibilitas' => $kriteria->aksesibilitas ?? null,
            'leaving_flow' => $hasil->leaving_flow ?? null,
            'entering_flow' => $hasil->entering_flow ?? null,
            'net_flow' => $hasil->net_flow ?? null,
            'rank' => $hasil->peringkat ?? null,
            'total_kecamatan' => $totalKecamatan,
        ];

        $faskesList = $kecamatanModel->fasilitasKesehatan;

        return view('detail-kecamatan', compact('kecamatan', 'faskesList'));
    }

    /**
     * Halaman peringkat - penduduk/kepadatan dari tabel kecamatan,
     * faskes/nakes agregasi live, akses dari kriteria_penilaian.
     */
    public function ranking()
    {
        $hasPromethee = Schema::hasTable('hasil_promethee');

        $query = Kecamatan::query()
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
            ->groupBy('kecamatan.id', 'kecamatan.WADMKC', 'kecamatan.jumlah_penduduk', 'kecamatan.kepadatan_penduduk', 'kriteria_penilaian.aksesibilitas');

        if ($hasPromethee) {
            $query->leftJoin('hasil_promethee', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
                ->addSelect([
                    'hasil_promethee.leaving_flow',
                    'hasil_promethee.entering_flow',
                    'hasil_promethee.net_flow',
                    'hasil_promethee.peringkat',
                ])
                ->groupBy(
                    'hasil_promethee.leaving_flow',
                    'hasil_promethee.entering_flow',
                    'hasil_promethee.net_flow',
                    'hasil_promethee.peringkat'
                )
                ->orderByRaw('hasil_promethee.net_flow DESC NULLS LAST')
                ->orderBy('kecamatan.WADMKC');
        } else {
            $query->orderBy('kecamatan.WADMKC', 'asc');
        }

        $kecamatans = $query->get();

        return view('peringkat', compact('kecamatans'));
    }
}
