<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_kecamatan' => Kecamatan::count(),
            'total_faskes' => FasilitasKesehatan::count(),
            'rumah_sakit' => FasilitasKesehatan::where('jenis', 'Rumah Sakit Umum')->count(),
            'puskesmas' => FasilitasKesehatan::where('jenis', 'Puskesmas')->count(),
            'klinik_utama' => FasilitasKesehatan::where('jenis', 'Klinik Utama')->count(),
            'klinik_pratama' => FasilitasKesehatan::where('jenis', 'Klinik Pratama')->count(),
        ]);
    }

    public function detail($id)
    {
        $kecamatan = Kecamatan::withCount('fasilitasKesehatan')
            ->withSum('fasilitasKesehatan', 'jumlah_tenaga_medis')
            ->findOrFail($id);

        $kriteria = KriteriaPenilaian::where('kecamatan_id', $id)->first();

        // Guard karena hasil PROMETHEE mungkin belum dihitung untuk kecamatan ini
        $hasil = Schema::hasTable('hasil_promethee')
            ? HasilPromethee::where('kecamatan_id', $id)->first()
            : null;

        return response()->json([
            'nama' => $kecamatan->WADMKC,
            'penduduk' => $kecamatan->jumlah_penduduk ?? null,
            'kepadatan' => $kecamatan->kepadatan_penduduk ?? null,
            'jumlah_faskes' => $kecamatan->fasilitas_kesehatan_count,
            'tenaga_medis' => (int) ($kecamatan->fasilitas_kesehatan_sum_jumlah_tenaga_medis ?? 0),
            'aksesibilitas' => $kriteria->aksesibilitas ?? null,
            'net_flow' => $hasil->net_flow ?? null,
            'peringkat' => $hasil->peringkat ?? null,
        ]);
    }

    public function detailFaskes($id)
    {
        $faskes = FasilitasKesehatan::with('kecamatan')->findOrFail($id);

        return response()->json([
            'nama' => $faskes->nama_faskes,
            'jenis' => $faskes->jenis,
            'kecamatan' => $faskes->kecamatan->WADMKC,
            'latitude' => $faskes->latitude,
            'longitude' => $faskes->longitude,
        ]);
    }
}
