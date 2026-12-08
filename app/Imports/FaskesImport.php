<?php

namespace App\Imports;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FaskesImport implements ToModel, WithHeadingRow
{
    public int $imported = 0;

    public int $skipped = 0;

    /** @var array<int, string> */
    public array $warnings = [];

    public function model(array $row): ?FasilitasKesehatan
    {
        $namaFaskes = trim((string) ($row['nama_faskes'] ?? $row['nama'] ?? ''));
        if ($namaFaskes === '') {
            $this->skipped++;
            $this->warnings[] = 'Baris tanpa nama_faskes dilewati.';

            return null;
        }

        $lat = isset($row['latitude']) && is_numeric($row['latitude']) ? (float) $row['latitude'] : null;
        $lon = isset($row['longitude']) && is_numeric($row['longitude']) ? (float) $row['longitude'] : null;

        if ($lat === null || $lon === null || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) {
            $this->skipped++;
            $this->warnings[] = "{$namaFaskes}: koordinat latitude/longitude tidak valid.";

            return null;
        }

        $kecamatanName = $row['kecamatan'] ?? $row['wadmkc'] ?? null;
        $kecamatan = Kecamatan::findByNameCaseInsensitive($kecamatanName);

        if (! $kecamatan) {
            $kecamatan = Kecamatan::findByCoordinates($lat, $lon);
        }

        if (! $kecamatan) {
            $this->skipped++;
            $label = trim((string) $kecamatanName) ?: 'kosong';
            $this->warnings[] = "{$namaFaskes}: kecamatan ({$label}) tidak ditemukan.";

            return null;
        }

        $jenis = trim((string) ($row['jenis'] ?? '')) ?: 'Puskesmas';
        $rawIkutInduk = strtolower(trim((string) ($row['ikut_puskesmas_induk'] ?? '')));
        $ikutInduk = in_array($rawIkutInduk, ['1', 'true', 'ya', 'yes'], true);
        $nakes = (! $ikutInduk && isset($row['jumlah_tenaga_medis']) && is_numeric($row['jumlah_tenaga_medis']))
            ? max(0, (int) $row['jumlah_tenaga_medis'])
            : 0;

        $this->imported++;

        return new FasilitasKesehatan([
            'nama_faskes' => $namaFaskes,
            'jenis' => $jenis,
            'kecamatan_id' => $kecamatan->id,
            'jumlah_tenaga_medis' => $nakes,
            'ikut_puskesmas_induk' => $ikutInduk,
            'latitude' => $lat,
            'longitude' => $lon,
            'geom' => DB::getDriverName() === 'pgsql'
                ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
                : null,
        ]);
    }
}
