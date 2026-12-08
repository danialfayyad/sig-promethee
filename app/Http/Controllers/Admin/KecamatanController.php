<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KecamatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kecamatans = Kecamatan::when($search, fn ($query, $term) => $query->searchName($term))
            ->orderBy('WADMKC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kecamatan.index', compact('kecamatans', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'WADMKC' => 'required|string|max:255',
            'geom' => 'nullable|string',
        ]);

        $geomWkt = $request->geom ? trim($request->geom) : null;
        if ($geomWkt !== null && $geomWkt !== '' && ! preg_match('/^(MULTI)?POLYGON\s*\(/i', $geomWkt)) {
            return back()->withErrors(['geom' => 'Format geom harus WKT POLYGON atau MULTIPOLYGON.'])->withInput();
        }

        $kecamatan = Kecamatan::create(['WADMKC' => $request->WADMKC]);

        if ($geomWkt && DB::getDriverName() === 'pgsql') {
            DB::update('UPDATE kecamatan SET geom = ST_GeomFromText(?, 4326) WHERE id = ?', [$geomWkt, $kecamatan->id]);
        }

        return redirect()->route('admin.kecamatan.index')->with('success', 'Data kecamatan berhasil ditambahkan.');
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $validated = $request->validate([
            'WADMKC' => ['required', 'string', 'max:255'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'kepadatan_penduduk' => ['nullable', 'numeric', 'min:0'],
        ]);

        $kecamatan->update($validated);

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', "Data {$kecamatan->WADMKC} berhasil diperbarui.");
    }

    public function destroy(Kecamatan $kecamatan)
    {
        $nama = $kecamatan->WADMKC;

        $kecamatan->fasilitasKesehatan()->delete();
        $kecamatan->kriteriaPenilaian()->delete();
        $kecamatan->hasilPromethee()->delete();
        $kecamatan->delete();

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', "Data {$nama} beserta data terkait berhasil dihapus.");
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $rawHeader = fgetcsv($handle);
        if (! is_array($rawHeader) || count($rawHeader) === 0) {
            fclose($handle);

            return redirect()->route('admin.kecamatan.index')->with('error', 'File CSV kosong atau tidak valid.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $rawHeader);

        $imported = 0;
        $notFound = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $data = array_combine($header, $row);
            $nama = trim($data['wadmkc'] ?? $data['kecamatan'] ?? '');

            $kecamatan = Kecamatan::findByNameCaseInsensitive($nama);

            if (! $kecamatan) {
                $notFound[] = $nama ?: '(baris tanpa nama kecamatan)';

                continue;
            }

            $kecamatan->update([
                'jumlah_penduduk' => $this->toNumber($data['jumlah_penduduk'] ?? null),
                'kepadatan_penduduk' => $this->toNumber($data['kepadatan_penduduk'] ?? null),
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "{$imported} data penduduk kecamatan berhasil diimpor.";
        if (count($notFound)) {
            $message .= ' Tidak ditemukan: '.implode(', ', $notFound).'.';
        }

        return redirect()->route('admin.kecamatan.index')->with($imported > 0 ? 'success' : 'error', $message);
    }

    public function downloadTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['wadmkc', 'jumlah_penduduk', 'kepadatan_penduduk']);
            fputcsv($handle, ['Kraksaan', '71679', '1896.00']);
            fputcsv($handle, ['Pajarakan', '35474', '1662.00']);
            fclose($handle);
        }, 'template-penduduk-kecamatan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function locate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $kecamatan = Kecamatan::findByCoordinates((float) $validated['lat'], (float) $validated['lng']);

        return response()->json([
            'kecamatan_id' => $kecamatan?->id,
            'nama' => $kecamatan?->WADMKC,
        ]);
    }

    private function toNumber(?string $value): ?float
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);
        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (str_contains($value, ',')) {
            $value = str_replace(',', '.', $value);
        }

        return is_numeric($value) ? (float) $value : null;
    }

    public function detail(Kecamatan $kecamatan): JsonResponse
    {
        $kecamatan->loadCount('fasilitasKesehatan');
        $kecamatan->loadSum('fasilitasKesehatan', 'jumlah_tenaga_medis');
        $kecamatan->load('kriteriaPenilaian');

        $hasil = Schema::hasTable('hasil_promethee')
            ? HasilPromethee::where('kecamatan_id', $kecamatan->id)->first()
            : null;

        return response()->json([
            'nama_kecamatan' => $kecamatan->WADMKC,
            'jumlah_penduduk' => $kecamatan->jumlah_penduduk,
            'kepadatan_penduduk' => $kecamatan->kepadatan_penduduk,
            'jumlah_faskes' => $kecamatan->fasilitas_kesehatan_count,
            'jumlah_tenaga_medis' => $kecamatan->fasilitas_kesehatan_sum_jumlah_tenaga_medis ?? 0,
            'aksesibilitas' => $kecamatan->kriteriaPenilaian->aksesibilitas ?? null,
            'leaving_flow' => $hasil->leaving_flow ?? null,
            'entering_flow' => $hasil->entering_flow ?? null,
            'net_flow' => $hasil->net_flow ?? null,
            'rank' => $hasil->peringkat ?? null,
        ]);
    }
}
