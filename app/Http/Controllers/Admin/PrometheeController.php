<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PrometheeExport;
use App\Http\Controllers\Controller;
use App\Models\HasilPromethee;
use App\Services\PrometheeService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PrometheeController extends Controller
{
    public function index(PrometheeService $service)
    {
        $summary = $service->summary();

        $results = HasilPromethee::with('kecamatan')
            ->orderBy('peringkat')
            ->get();

        $weights = config('promethee.weights');
        $directions = config('promethee.directions');
        $preference = config('promethee.preference', 'proposal');
        $stats = $service->descriptiveStats($preference);

        return view('admin.promethee.index', compact('summary', 'results', 'weights', 'directions', 'preference', 'stats'));
    }

    public function calculate(Request $request, PrometheeService $service)
    {
        $customWeights = null;
        if ($request->has('weights')) {
            $validated = $request->validate([
                'weights' => ['required', 'array'],
                'weights.jumlah_penduduk' => ['required', 'numeric', 'min:0', 'max:1'],
                'weights.kepadatan_penduduk' => ['required', 'numeric', 'min:0', 'max:1'],
                'weights.jumlah_faskes' => ['required', 'numeric', 'min:0', 'max:1'],
                'weights.jumlah_tenaga_medis' => ['required', 'numeric', 'min:0', 'max:1'],
                'weights.aksesibilitas' => ['required', 'numeric', 'min:0', 'max:1'],
                'preference' => ['nullable', 'in:proposal,usual,vshape'],
            ]);

            $customWeights = array_map('floatval', $validated['weights']);
            $preference = $validated['preference'] ?? null;
        } else {
            $validated = $request->validate([
                'preference' => ['nullable', 'in:proposal,usual,vshape'],
            ]);
            $preference = $validated['preference'] ?? null;
        }

        try {
            $out = $service->calculate($customWeights, $preference);

            $modeLabels = [
                'proposal' => 'Kombinasi Proposal (Tipe III, IV, V)',
                'usual' => 'Usual (Tipe I)',
                'vshape' => 'V-Shape (Tipe III)',
            ];
            $modeLabel = $modeLabels[$out['preference']] ?? $out['preference'];

            $message = "Perhitungan PROMETHEE II ({$modeLabel}) berhasil: {$out['count']} kecamatan dianalisis.";
            if (count($out['missing_akses']) > 0) {
                $message .= ' Catatan: '.count($out['missing_akses']).' kecamatan belum mengisi aksesibilitas ('.implode(', ', $out['missing_akses']).').';
            }

            return redirect()->route('admin.promethee.index')
                ->with('success', $message);
        } catch (\Throwable $e) {
            return redirect()->route('admin.promethee.index')
                ->with('error', 'Gagal menghitung PROMETHEE: '.$e->getMessage())
                ->withInput();
        }
    }

    public function export()
    {
        return Excel::download(new PrometheeExport, 'hasil-promethee-probolinggo.xlsx');
    }
}
