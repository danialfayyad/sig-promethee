<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $kecamatans = Kecamatan::with('kriteriaPenilaian')
            ->withCount('fasilitasKesehatan')
            ->withSum('fasilitasKesehatan', 'jumlah_tenaga_medis')
            ->when($search, fn ($q) => $q->where('WADMKC', 'like', "%{$search}%"))
            ->orderBy('WADMKC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kriteria.index', compact('kecamatans', 'search'));
    }

    public function edit(Kecamatan $kecamatan)
    {
        return view('admin.kriteria.edit', [
            'kecamatan' => $kecamatan,
            'kriteria' => $kecamatan->kriteriaPenilaian,
            'jumlahFaskes' => $kecamatan->fasilitasKesehatan()->count(),
            'jumlahTenagaMedis' => $kecamatan->fasilitasKesehatan()->sum('jumlah_tenaga_medis'),
        ]);
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $validated = $request->validate([
            'aksesibilitas' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Pastikan kolom legacy jumlah_faskes tetap terisi jika masih NOT NULL di PostgreSQL
        if (Schema::hasColumn('kriteria_penilaian', 'jumlah_faskes')) {
            $validated['jumlah_faskes'] = $kecamatan->fasilitasKesehatan()->count();
        }

        $kecamatan->kriteriaPenilaian()->updateOrCreate(
            ['kecamatan_id' => $kecamatan->id],
            $validated
        );

        return redirect()->route('admin.kriteria.index')
            ->with('success', "Aksesibilitas {$kecamatan->WADMKC} berhasil disimpan.");
    }
}
