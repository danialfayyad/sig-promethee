<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Exception;

class FasilitasKesehatanOSMController extends Controller
{
    public function fetchFromOpenStreetMap()
    {
        $url = "https://nominatim.openstreetmap.org/search";
        
        // Daftar kata kunci pencarian yang akan disapu sekaligus
        $keywords = [
            'Puskesmas Kabupaten Probolinggo',
            'Rumah Sakit Kabupaten Probolinggo',
            'Klinik Kabupaten Probolinggo'
        ];

        $totalCount = 0;

        try {
            foreach ($keywords as $keyword) {
                $response = Http::withUserAgent('SIGProbolinggoApp/1.0 (student project)')
                    ->withoutVerifying()
                    ->timeout(30)
                    ->get($url, [
                        'q'      => $keyword,
                        'format' => 'json',
                        'limit'  => 30,
                    ]);

                if ($response->successful()) {
                    $places = $response->json();

                    foreach ($places as $place) {
                        $name = $place['display_name'] ?? 'Fasilitas Kesehatan';
                        $lat = $place['lat'] ?? null;
                        $lon = $place['lon'] ?? null;

                        if ($lat && $lon) {
                            // Ambil nama depan/utama faskes
                            $nameParts = explode(',', $name);
                            $faskesName = trim($nameParts[0]);

                            // Tentukan jenis berdasarkan keyword atau nama
                            $jenis = 'Puskesmas';
                            $lowerName = strtolower($faskesName);
                            if (str_contains($lowerName, 'rs') || str_contains($lowerName, 'rumah sakit') || str_contains($lowerName, 'rsud')) {
                                $jenis = 'Rumah Sakit Umum';
                            } elseif (str_contains($lowerName, 'klinik')) {
                                $jenis = 'Klinik Pratama';
                            }

                            $kecamatan = Kecamatan::first();

                            // Simpan atau update agar tidak duplikat
                            FasilitasKesehatan::updateOrCreate(
                                ['nama_faskes' => $faskesName],
                                [
                                    'jenis'        => $jenis,
                                    'kecamatan_id' => $kecamatan ? $kecamatan->id : 1,
                                    'latitude'     => $lat,
                                    'longitude'    => $lon,
                                    'geom'         => DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)"),
                                ]
                            );
                            $totalCount++;
                        }
                    }
                }
            }

            return back()->with('success', "Berhasil menarik total {$totalCount} data fasilitas kesehatan (Puskesmas, RS, Klinik) secara otomatis!");

        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}