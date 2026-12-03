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
        
        $keywords = [
            'Puskesmas Kabupaten Probolinggo',
            'Rumah Sakit Kabupaten Probolinggo',
            'Klinik Kabupaten Probolinggo'
        ];

        $totalCount = 0;
        $skippedNoGeom = 0;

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
                            $latF = (float) $lat;
                            $lonF = (float) $lon;

                            // Validasi koordinat dalam bbox Kabupaten Probolinggo (approx)
                            // Lat ~ -8.3 s/d -7.6, Lon ~ 113.0 s/d 113.8
                            if ($latF < -8.5 || $latF > -7.4 || $lonF < 112.8 || $lonF > 114.0) {
                                $skippedNoGeom++;
                                continue;
                            }

                            $nameParts = explode(',', $name);
                            $faskesName = trim($nameParts[0]);
                            $jenis = 'Puskesmas';
                            $lowerName = strtolower($faskesName);
                            if (str_contains($lowerName, 'rs') || str_contains($lowerName, 'rumah sakit') || str_contains($lowerName, 'rsud')) {
                                $jenis = 'Rumah Sakit Umum';
                            } elseif (str_contains($lowerName, 'klinik')) {
                                $jenis = 'Klinik Pratama';
                            }

                            // Tentukan kecamatan via ST_Contains, bukan Kecamatan::first()
                            $kecamatan = null;
                            try {
                                $kecamatan = Kecamatan::whereNotNull('geom')
                                    ->whereRaw('ST_Contains(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))', [$lonF, $latF])
                                    ->first();
                            } catch (\Throwable $e) {
                                // Jika PostGIS belum tersedia (mis. sqlite test), fallback ke first
                                $kecamatan = Kecamatan::first();
                            }

                            if (! $kecamatan) {
                                // Fallback: kecamatan terdekat via centroid distance (jika geom tersedia)
                                try {
                                    $kecamatan = Kecamatan::whereNotNull('geom')
                                        ->orderByRaw('ST_Distance(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))', [$lonF, $latF])
                                        ->first();
                                } catch (\Throwable $e) {
                                    $kecamatan = Kecamatan::first();
                                }
                            }

                            if (! $kecamatan) {
                                // benar-benar tidak ada kecamatan di DB — skip
                                continue;
                            }

                            // geom dibuat via float-cast (aman dari SQL injection karena sudah numeric)
                            FasilitasKesehatan::updateOrCreate(
                                ['nama_faskes' => $faskesName],
                                [
                                    'jenis'        => $jenis,
                                    'kecamatan_id' => $kecamatan->id,
                                    'latitude'     => $latF,
                                    'longitude'    => $lonF,
                                    'geom'         => DB::raw("ST_SetSRID(ST_MakePoint({$lonF}, {$latF}), 4326)"),
                                ]
                            );
                            $totalCount++;
                        }
                    }
                }
            }

            $msg = "Berhasil menarik {$totalCount} data (Puskesmas, RS, Klinik).";
            if ($skippedNoGeom > 0) {
                $msg .= " {$skippedNoGeom} data di luar wilayah Probolinggo dilewati.";
            }

            return back()->with('success', $msg);

        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}