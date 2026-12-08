<?php

namespace App\Http\Controllers;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class FasilitasKesehatanOSMController extends Controller
{
    public function fetchFromOpenStreetMap()
    {
        $url = 'https://nominatim.openstreetmap.org/search';

        $keywords = [
            'Puskesmas Kabupaten Probolinggo',
            'Rumah Sakit Kabupaten Probolinggo',
            'Klinik Kabupaten Probolinggo',
        ];

        $totalCount = 0;
        $skippedOutOfBounds = 0;
        $isPgsql = DB::getDriverName() === 'pgsql';

        try {
            foreach ($keywords as $keyword) {
                $response = Http::withUserAgent('SIGProbolinggoApp/1.0 (student project)')
                    ->timeout(30)
                    ->get($url, [
                        'q' => $keyword,
                        'format' => 'json',
                        'limit' => 30,
                    ]);

                if (! $response->successful()) {
                    continue;
                }

                $places = $response->json() ?? [];

                foreach ($places as $place) {
                    $name = $place['display_name'] ?? 'Fasilitas Kesehatan';
                    $lat = $place['lat'] ?? null;
                    $lon = $place['lon'] ?? null;

                    if (! is_numeric($lat) || ! is_numeric($lon)) {
                        continue;
                    }

                    $latF = (float) $lat;
                    $lonF = (float) $lon;

                    // Validasi koordinat dalam bounding box Kabupaten Probolinggo
                    if ($latF < -8.5 || $latF > -7.4 || $lonF < 112.8 || $lonF > 114.0) {
                        $skippedOutOfBounds++;

                        continue;
                    }

                    $faskesName = trim(explode(',', $name)[0]);
                    $lowerName = strtolower($faskesName);
                    $jenis = 'Puskesmas';

                    if (str_contains($lowerName, 'rs') || str_contains($lowerName, 'rumah sakit') || str_contains($lowerName, 'rsud')) {
                        $jenis = 'Rumah Sakit Umum';
                    } elseif (str_contains($lowerName, 'klinik')) {
                        $jenis = 'Klinik Pratama';
                    }

                    $kecamatan = Kecamatan::findByCoordinates($latF, $lonF) ?? Kecamatan::first();
                    if (! $kecamatan) {
                        continue;
                    }

                    FasilitasKesehatan::updateOrCreate(
                        ['nama_faskes' => $faskesName],
                        [
                            'jenis' => $jenis,
                            'kecamatan_id' => $kecamatan->id,
                            'latitude' => $latF,
                            'longitude' => $lonF,
                            'geom' => $isPgsql
                                ? DB::raw("ST_SetSRID(ST_MakePoint({$lonF}, {$latF}), 4326)")
                                : null,
                        ]
                    );
                    $totalCount++;
                }
            }

            $msg = "Berhasil menarik {$totalCount} data (Puskesmas, RS, Klinik).";
            if ($skippedOutOfBounds > 0) {
                $msg .= " {$skippedOutOfBounds} data di luar wilayah Probolinggo dilewati.";
            }

            return back()->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }
}
