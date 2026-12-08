<?php

namespace App\Http\Controllers\Admin;

use App\Exports\FaskesExport;
use App\Http\Controllers\Controller;
use App\Imports\FaskesImport;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FasilitasKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $operator = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $faskes = FasilitasKesehatan::with('kecamatan')
            ->when($search, function ($query) use ($search, $operator) {
                $query->where(function ($sub) use ($search, $operator) {
                    $sub->where('nama_faskes', $operator, "%{$search}%")
                        ->orWhere('jenis', $operator, "%{$search}%");
                });
            })
            ->orderBy('nama_faskes')
            ->paginate(10)
            ->withQueryString();

        $kecamatans = Kecamatan::orderBy('WADMKC')->get();

        return view('admin.faskes.index', compact('faskes', 'search', 'kecamatans'));
    }

    public function store(Request $request)
    {
        $ikutInduk = $request->boolean('ikut_puskesmas_induk');

        $validated = $request->validate([
            'nama_faskes' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string'],
            'kecamatan_id' => ['nullable', 'exists:kecamatan,id'],
            'jumlah_tenaga_medis' => [$ikutInduk ? 'nullable' : 'required', 'integer', 'min:0'],
            'ikut_puskesmas_induk' => ['nullable', 'boolean'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lon = (float) $validated['longitude'];
        $lat = (float) $validated['latitude'];

        $kecamatanId = $validated['kecamatan_id'] ?? Kecamatan::findByCoordinates($lat, $lon)?->id;
        if (! $kecamatanId) {
            return back()
                ->withErrors(['kecamatan_id' => 'Pilih kecamatan wilayah atau pastikan koordinat berada di dalam Kabupaten Probolinggo.'])
                ->withInput();
        }

        FasilitasKesehatan::create([
            'nama_faskes' => $validated['nama_faskes'],
            'jenis' => $validated['jenis'],
            'kecamatan_id' => $kecamatanId,
            'jumlah_tenaga_medis' => $ikutInduk ? 0 : (int) $validated['jumlah_tenaga_medis'],
            'ikut_puskesmas_induk' => $ikutInduk,
            'latitude' => $lat,
            'longitude' => $lon,
            'geom' => DB::getDriverName() === 'pgsql'
                ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
                : null,
        ]);

        return redirect()
            ->route('admin.faskes.index')
            ->with('success', 'Data fasilitas kesehatan berhasil ditambahkan.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $import = new FaskesImport;
        Excel::import($import, $request->file('csv_file'));

        $message = "{$import->imported} data fasilitas kesehatan berhasil diimpor.";
        if ($import->skipped > 0) {
            $sampleWarnings = implode(' ', array_slice($import->warnings, 0, 3));
            $message .= " {$import->skipped} baris dilewati. {$sampleWarnings}";
        }

        $flashType = $import->imported > 0 ? 'success' : 'error';

        return back()->with($flashType, trim($message));
    }

    public function downloadTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'nama_faskes',
                'jenis',
                'kecamatan',
                'jumlah_tenaga_medis',
                'ikut_puskesmas_induk',
                'latitude',
                'longitude',
            ]);
            fputcsv($handle, [
                'Puskesmas Kraksaan',
                'Puskesmas',
                'Kraksaan',
                '42',
                '0',
                '-7.760400',
                '113.413900',
            ]);
            fputcsv($handle, [
                'RSUD Waluyo Jati',
                'Rumah Sakit Umum',
                'Kraksaan',
                '145',
                '0',
                '-7.759500',
                '113.416200',
            ]);
            fputcsv($handle, [
                'Pustu Contoh Desa',
                'Puskesmas Pembantu',
                'Sukapura',
                '0',
                '1',
                '-7.901200',
                '113.045600',
            ]);
            fclose($handle);
        }, 'template-faskes.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function export()
    {
        return Excel::download(new FaskesExport, 'data-faskes-probolinggo.xlsx');
    }

    public function update(Request $request, FasilitasKesehatan $faskes)
    {
        $ikutInduk = $request->boolean('ikut_puskesmas_induk');

        $validated = $request->validate([
            'nama_faskes' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string'],
            'kecamatan_id' => ['required', 'exists:kecamatan,id'],
            'jumlah_tenaga_medis' => [$ikutInduk ? 'nullable' : 'required', 'integer', 'min:0'],
            'ikut_puskesmas_induk' => ['nullable', 'boolean'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $lon = (float) $validated['longitude'];
        $lat = (float) $validated['latitude'];
        $validated['jumlah_tenaga_medis'] = $ikutInduk ? 0 : (int) $validated['jumlah_tenaga_medis'];
        $validated['ikut_puskesmas_induk'] = $ikutInduk;
        $validated['geom'] = DB::getDriverName() === 'pgsql'
            ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
            : null;

        $faskes->update($validated);

        return redirect()
            ->route('admin.faskes.index')
            ->with('success', "{$faskes->nama_faskes} berhasil diperbarui.");
    }

    public function destroy(FasilitasKesehatan $faskes)
    {
        $nama = $faskes->nama_faskes;
        $faskes->delete();

        return redirect()
            ->route('admin.faskes.index')
            ->with('success', "{$nama} berhasil dihapus.");
    }

    public function destroyAll()
    {
        $count = FasilitasKesehatan::count();

        if ($count === 0) {
            return redirect()
                ->route('admin.faskes.index')
                ->with('error', 'Tidak ada data untuk dihapus.');
        }

        FasilitasKesehatan::query()->delete();

        return redirect()
            ->route('admin.faskes.index')
            ->with('success', "Berhasil menghapus {$count} data fasilitas kesehatan.");
    }
}
