<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;

class FasilitasKesehatanController extends Controller
{
    // Menampilkan halaman form tambah data
    public function create()
    {
        // Mengambil semua data kecamatan untuk diletakkan di Dropdown
        $kecamatans = Kecamatan::orderBy('WADMKC', 'asc')->get();
        return view('faskes.create', compact('kecamatans'));
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_faskes' => 'required|string|max:255',
            'jenis' => 'required|string',
            'kecamatan_id' => 'required|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Simpan data biasa
        $faskes = new FasilitasKesehatan();
        $faskes->nama_faskes = $request->nama_faskes;
        $faskes->jenis = $request->jenis;
        $faskes->kecamatan_id = $request->kecamatan_id;
        $faskes->latitude = $request->latitude;
        $faskes->longitude = $request->longitude;
        
        // Simpan data spasial (POINT) menggunakan query PostGIS
        $faskes->geom = DB::raw("ST_SetSRID(ST_MakePoint({$request->longitude}, {$request->latitude}), 4326)");
        
        $faskes->save();

        return redirect()->back()->with('success', 'Fasilitas Kesehatan berhasil ditambahkan!');
    }
}