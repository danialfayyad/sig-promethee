<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Services\PrometheeService;

class DashboardController extends Controller
{
    public function index(PrometheeService $service)
    {
        $summary = $service->summary();

        $readiness = [
            'tanpa_geom' => Kecamatan::whereNull('geom')->count(),
            'tanpa_penduduk' => Kecamatan::whereNull('jumlah_penduduk')->count(),
            'tanpa_akses' => Kecamatan::where(function ($query) {
                $query->doesntHave('kriteriaPenilaian')
                    ->orWhereHas('kriteriaPenilaian', fn ($q) => $q->whereNull('aksesibilitas'));
            })->count(),
            'faskes_tanpa_nakes' => FasilitasKesehatan::where(function ($query) {
                $query->whereNull('jumlah_tenaga_medis')
                    ->orWhere('jumlah_tenaga_medis', 0);
            })->count(),
        ];

        $data = [
            'totalKecamatan' => $summary['total_kecamatan'],
            'totalFaskes' => FasilitasKesehatan::count(),
            'totalKriteria' => KriteriaPenilaian::count(),
            'totalPrioritas' => $summary['calculated'],
            'topPrioritas' => $summary['top'],
            'lastUpdate' => $summary['last_update'],
            'isComplete' => $summary['is_complete'],
            'readiness' => $readiness,
        ];

        return view('admin.dashboard', $data);
    }
}
