<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Models\HasilPromethee;
use App\Services\PrometheeService;

class DashboardController extends Controller
{
    public function index(PrometheeService $service)
    {

        $summary = $service->summary();

        $data = [

            'totalKecamatan' => $summary['total_kecamatan'],
            'totalFaskes' => FasilitasKesehatan::count(),
            'totalKriteria' => KriteriaPenilaian::count(),
            'totalPrioritas' => $summary['calculated'],
            'topPrioritas' => $summary['top'],
            'lastUpdate' => $summary['last_update'],
            'isComplete' => $summary['is_complete'],
        ];

        return view('admin.dashboard',$data);

    }
}