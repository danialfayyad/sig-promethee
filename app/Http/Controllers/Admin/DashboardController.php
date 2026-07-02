<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Models\HasilPromethee;

class DashboardController extends Controller
{
    public function index()
    {

        $data = [

            'totalKecamatan' => Kecamatan::count(),

            'totalFaskes' => FasilitasKesehatan::count(),

            'totalKriteria' => KriteriaPenilaian::count(),

            'totalPrioritas' => '-',

        ];

        return view('admin.dashboard',$data);

    }
}