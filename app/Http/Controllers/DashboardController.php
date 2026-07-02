<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\FasilitasKesehatan;


class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([

            'total_kecamatan' => Kecamatan::count(),

            'total_faskes' => FasilitasKesehatan::count(),

            'rumah_sakit' => FasilitasKesehatan::where('jenis', 'Rumah Sakit Umum')->count(),

            'puskesmas' => FasilitasKesehatan::where('jenis', 'Puskesmas')->count(),

            'klinik_utama' => FasilitasKesehatan::where('jenis', 'Klinik Utama')->count(),

            'klinik_pratama' => FasilitasKesehatan::where('jenis', 'Klinik Pratama')->count(),

        ]);
    }

    public function detail($id)
    {
        $kecamatan = Kecamatan::findOrFail($id);

        // Hitung jumlah faskes pada kecamatan tersebut
        $jumlahFaskes = FasilitasKesehatan::where('kecamatan_id', $id)->count();

        return response()->json([
            'nama' => $kecamatan->WADMKC,

            // sementara karena data kriteria belum ada
            'penduduk' => '-',

            'kepadatan' => '-',

            'tenaga_medis' => '-',

            'jumlah_faskes' => $jumlahFaskes,
        ]);
    }
}