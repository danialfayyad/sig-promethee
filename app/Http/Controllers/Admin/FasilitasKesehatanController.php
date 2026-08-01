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
            // Pastikan baris di bawah ini menggunakan paginate(), bukan get()
            ->paginate(10) 
            ->withQueryString();

        $kecamatans = Kecamatan::orderBy('WADMKC')->get();

        return view('admin.faskes.index', compact('faskes', 'search', 'kecamatans'));
    }

    // Method create() dikosongkan karena tambah data menggunakan modal di index
    public function create()
    {
        return abort(404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_faskes'  => 'required',
            'jenis'        => 'required',
            'kecamatan_id' => 'required',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
        ]);

        FasilitasKesehatan::create([
            'nama_faskes'  => $request->nama_faskes,
            'jenis'        => $request->jenis,
            'kecamatan_id' => $request->kecamatan_id,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'geom'         => DB::raw(
                "ST_SetSRID(
                    ST_MakePoint(
                        {$request->longitude},
                        {$request->latitude}
                    ),4326)"
            )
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

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}