<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $prioritasTertinggi = (Schema::hasTable('hasil_promethee') && Schema::hasTable('kecamatan'))
            ? DB::table('hasil_promethee')
                ->join('kecamatan', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
                ->orderByDesc('net_flow')
                ->limit(5)
                ->select(
                    'kecamatan.id',
                    'kecamatan.WADMKC as nama_kecamatan',
                    'hasil_promethee.net_flow',
                    'hasil_promethee.peringkat'
                )
                ->get()
            : collect();

        return view('home', compact('prioritasTertinggi'));
    }
}
