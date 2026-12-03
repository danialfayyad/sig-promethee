<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FaskesImport;

class FasilitasKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $faskes = FasilitasKesehatan::with('kecamatan')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_faskes', 'like', "%{$search}%");
            })
            ->orderBy('nama_faskes')
            ->paginate(10)
            ->withQueryString();

        $kecamatans = Kecamatan::orderBy('WADMKC')->get();

        return view('admin.faskes.index', compact('faskes', 'search', 'kecamatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_faskes'          => 'required|string|max:255',
            'jenis'                => 'required|string',
            'kecamatan_id'         => 'required|exists:kecamatan,id',
            'jumlah_tenaga_medis'  => 'required|integer|min:0',
            'latitude'             => 'required|numeric|between:-90,90',
            'longitude'            => 'required|numeric|between:-180,180',
        ]);

        $lon = (float) $validated['longitude'];
        $lat = (float) $validated['latitude'];

        FasilitasKesehatan::create([
            'nama_faskes'         => $validated['nama_faskes'],
            'jenis'               => $validated['jenis'],
            'kecamatan_id'        => $validated['kecamatan_id'],
            'jumlah_tenaga_medis' => $validated['jumlah_tenaga_medis'],
            'latitude'            => $lat,
            'longitude'           => $lon,
            'geom'                => DB::getDriverName() === 'pgsql'
                ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
                : null,
        ]);

        return redirect()
                ->route('admin.faskes.index')
                ->with('success', 'Data berhasil ditambahkan.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);

        Excel::import(
            new FaskesImport,
            $request->file('csv_file')
        );

        return back()->with('success', 'Import berhasil.');
    }

    public function update(Request $request, FasilitasKesehatan $faskes)
    {
        $validated = $request->validate([
            'nama_faskes' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string'],
            'kecamatan_id' => ['required', 'exists:kecamatan,id'],
            'jumlah_tenaga_medis' => ['required', 'integer', 'min:0'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lon = (float) $validated['longitude'];
        $lat = (float) $validated['latitude'];
        $validated['geom'] = DB::getDriverName() === 'pgsql'
            ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
            : null;

        $faskes->update($validated);

        return redirect()->route('admin.faskes.index')->with('success', "{$faskes->nama_faskes} berhasil diperbarui.");
    }

    public function destroy(FasilitasKesehatan $faskes)
    {
        $nama = $faskes->nama_faskes;
        $faskes->delete();

        return redirect()->route('admin.faskes.index')->with('success', "{$nama} berhasil dihapus.");
    }

    public function destroyAll()
{
    $count = FasilitasKesehatan::count();

    if ($count === 0) {
        return redirect()->route('admin.faskes.index')->with('error', 'Tidak ada data untuk dihapus.');
    }

    FasilitasKesehatan::query()->delete();

    return redirect()->route('admin.faskes.index')->with('success', "Berhasil menghapus {$count} data fasilitas kesehatan.");
}
}