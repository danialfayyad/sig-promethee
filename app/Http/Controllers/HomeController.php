<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $prioritasTertinggi = DB::table('hasil_promethee')
            ->join('kecamatan', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
            ->orderByDesc('net_flow')
            ->limit(5)
            ->select('kecamatan.WADMKC as nama_kecamatan', 'hasil_promethee.net_flow', 'hasil_promethee.peringkat')
            ->get();

        $terbaruDiperbarui = DB::table('kecamatan')
            ->leftJoin('fasilitas_kesehatan', 'fasilitas_kesehatan.kecamatan_id', '=', 'kecamatan.id')
            ->select('kecamatan.WADMKC as nama_kecamatan', DB::raw('COUNT(fasilitas_kesehatan.id) as jumlah_faskes'))
            ->groupBy('kecamatan.WADMKC')
            ->orderByDesc('jumlah_faskes')
            ->limit(5)
            ->get();

        return view('home', compact('prioritasTertinggi', 'terbaruDiperbarui'));
    }
}