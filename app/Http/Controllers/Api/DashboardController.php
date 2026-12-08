<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FasilitasKesehatan;
use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $countsByJenis = FasilitasKesehatan::query()
            ->select('jenis', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        return response()->json([
            'total_kecamatan' => Kecamatan::count(),
            'total_faskes' => (int) $countsByJenis->sum(),
            'rumah_sakit' => (int) ($countsByJenis['Rumah Sakit Umum'] ?? 0),
            'puskesmas' => (int) ($countsByJenis['Puskesmas'] ?? 0),
            'klinik_utama' => (int) ($countsByJenis['Klinik Utama'] ?? 0),
            'klinik_pratama' => (int) ($countsByJenis['Klinik Pratama'] ?? 0),
        ]);
    }

    public function detail($id)
    {
        $kecamatan = Kecamatan::withCount('fasilitasKesehatan')
            ->withSum('fasilitasKesehatan', 'jumlah_tenaga_medis')
            ->findOrFail($id);

        $kriteria = KriteriaPenilaian::where('kecamatan_id', $id)->first();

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
            'kecamatan' => $faskes->kecamatan?->WADMKC ?? '-',
            'latitude' => $faskes->latitude,
            'longitude' => $faskes->longitude,
        ]);
    }
}
