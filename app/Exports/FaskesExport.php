<?php

namespace App\Exports;

use App\Models\FasilitasKesehatan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FaskesExport implements FromCollection, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    public function collection(): Collection
    {
        return FasilitasKesehatan::with('kecamatan')
            ->orderBy('nama_faskes')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Faskes',
            'Jenis',
            'Kecamatan',
            'Jumlah Tenaga Medis',
            'Status Tenaga Medis',
            'Latitude',
            'Longitude',
        ];
    }

    /** @param FasilitasKesehatan $row */
    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->nama_faskes,
            $row->jenis,
            $row->kecamatan->WADMKC ?? '-',
            $row->ikut_puskesmas_induk ? 0 : (int) ($row->jumlah_tenaga_medis ?? 0),
            $row->ikut_puskesmas_induk ? 'Mengikuti Puskesmas Induk' : 'Tercatat Terpisah',
            (float) $row->latitude,
            (float) $row->longitude,
        ];
    }
}
