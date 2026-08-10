<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Models\HasilPromethee;
use Illuminate\Support\Facades\Schema;

class KecamatanController extends Controller
{
    public function show($id)
    {
        $kecamatanModel = Kecamatan::findOrFail($id);

        $kriteria = KriteriaPenilaian::where('kecamatan_id', $id)->first();

        $hasil = Schema::hasTable('hasil_promethee')
            ? HasilPromethee::where('kecamatan_id', $id)->first()
            : null;

        $kecamatan = (object) [
            'nama_kecamatan'     => $kecamatanModel->WADMKC,
            'jumlah_penduduk'    => $kriteria->jumlah_penduduk ?? null,
            'kepadatan_penduduk' => $kriteria->kepadatan_penduduk ?? null,
            'jumlah_faskes'      => $kriteria->jumlah_faskes ?? null,
            'jumlah_tenaga_medis'=> $kriteria->jumlah_tenaga_medis ?? null,
            'aksesibilitas'      => $kriteria->aksesibilitas ?? null,
            'leaving_flow'       => $hasil->leaving_flow ?? null,
            'entering_flow'      => $hasil->entering_flow ?? null,
            'net_flow'           => $hasil->net_flow ?? null,
            'rank'               => $hasil->peringkat ?? null,
        ];

        return view('detail-kecamatan', compact('kecamatan'));
    }

    /**
     * Menampilkan halaman peringkat seluruh kecamatan
     */
    public function ranking()
    {
        // Cek apakah tabel hasil_promethee sudah di-migrate
        $hasPromethee = Schema::hasTable('hasil_promethee');

        // Sesuaikan nama tabel 'kecamatan' dan 'kriteria_penilaian' tanpa akhiran 's'
        $query = Kecamatan::leftJoin('kriteria_penilaian', 'kecamatan.id', '=', 'kriteria_penilaian.kecamatan_id')
            ->select(
                'kecamatan.id',
                'kecamatan.WADMKC as nama_kecamatan', 
                'kriteria_penilaian.jumlah_penduduk',
                'kriteria_penilaian.kepadatan_penduduk',
                'kriteria_penilaian.jumlah_faskes',
                'kriteria_penilaian.jumlah_tenaga_medis',
                'kriteria_penilaian.aksesibilitas'
            );

        if ($hasPromethee) {
            // Join ke tabel hasil_promethee
            $query->leftJoin('hasil_promethee', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
                  ->addSelect(
                      'hasil_promethee.leaving_flow',
                      'hasil_promethee.entering_flow',
                      'hasil_promethee.net_flow'
                  )
                  ->orderByDesc('hasil_promethee.net_flow');
        } else {
            // Fallback jika belum ada tabel hasil (urut abjad)
            $query->orderBy('kecamatan.WADMKC', 'asc');
        }

        $kecamatans = $query->get();

        return view('peringkat', compact('kecamatans')); // Sesuaikan dengan nama file view Anda
    }
}