<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PrometheeService;
use Illuminate\Http\Request;

class PrometheeController extends Controller
{
    public function index(PrometheeService $service)
    {
        $summary = $service->summary();

        $results = \App\Models\HasilPromethee::with('kecamatan')
            ->orderBy('peringkat')
            ->get();

        $weights = config('promethee.weights');
        $directions = config('promethee.directions');

        return view('admin.promethee.index', compact('summary', 'results', 'weights', 'directions'));
    }

    public function calculate(PrometheeService $service)
    {
        try {
            $out = $service->calculate();

            return redirect()->route('admin.promethee.index')
                ->with('success', "Perhitungan PROMETHEE II berhasil — {$out['count']} kecamatan dianalisis dan diperingkat.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.promethee.index')
                ->with('error', 'Gagal menghitung PROMETHEE: ' . $e->getMessage());
        }
    }
}
