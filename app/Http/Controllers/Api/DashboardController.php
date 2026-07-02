<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

        $jumlahFaskes = FasilitasKesehatan::where('kecamatan_id', $id)->count();

        return response()->json([
            'nama' => $kecamatan->WADMKC,
            'penduduk' => '-',
            'kepadatan' => '-',
            'tenaga_medis' => '-',
            'jumlah_faskes' => $jumlahFaskes,
        ]);
    }

    public function detailFaskes($id)
    {
        $faskes = FasilitasKesehatan::with('kecamatan')->findOrFail($id);

        return response()->json([
            'nama'       => $faskes->nama_faskes,
            'jenis'      => $faskes->jenis,
            'kecamatan'  => $faskes->kecamatan->WADMKC,
            'latitude'   => $faskes->latitude,
            'longitude'  => $faskes->longitude,
        ]);
    }

}