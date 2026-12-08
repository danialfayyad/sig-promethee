<?php

namespace App\Exports;

use App\Models\Kecamatan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PrometheeExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Kecamatan::query()
            ->leftJoin('kriteria_penilaian', 'kecamatan.id', '=', 'kriteria_penilaian.kecamatan_id')
            ->leftJoin('fasilitas_kesehatan', 'kecamatan.id', '=', 'fasilitas_kesehatan.kecamatan_id')
            ->leftJoin('hasil_promethee', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
            ->select([
                'kecamatan.WADMKC as nama_kecamatan',
                'kecamatan.jumlah_penduduk',
                'kecamatan.kepadatan_penduduk',
                DB::raw('COUNT(DISTINCT fasilitas_kesehatan.id) as jumlah_faskes'),
                DB::raw('COALESCE(SUM(fasilitas_kesehatan.jumlah_tenaga_medis), 0) as jumlah_tenaga_medis'),
                'kriteria_penilaian.aksesibilitas',
                'hasil_promethee.leaving_flow',
                'hasil_promethee.entering_flow',
                'hasil_promethee.net_flow',
                'hasil_promethee.peringkat',
            ])
            ->groupBy(
                'kecamatan.id',
                'kecamatan.WADMKC',
                'kecamatan.jumlah_penduduk',
                'kecamatan.kepadatan_penduduk',
                'kriteria_penilaian.aksesibilitas',
                'hasil_promethee.leaving_flow',
                'hasil_promethee.entering_flow',
                'hasil_promethee.net_flow',
                'hasil_promethee.peringkat'
            )
            ->orderByRaw('hasil_promethee.peringkat ASC NULLS LAST')
            ->orderBy('kecamatan.WADMKC')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Peringkat',
            'Kecamatan',
            'Jumlah Penduduk',
            'Kepadatan Penduduk (jiwa/km2)',
            'Jumlah Faskes',
            'Jumlah Tenaga Medis',
            'Aksesibilitas (km)',
            'Leaving Flow (Phi+)',
            'Entering Flow (Phi-)',
            'Net Flow (Phi)',
        ];
    }

    public function map($row): array
    {
        return [
            $row->peringkat ?? '-',
            $row->nama_kecamatan,
            $row->jumlah_penduduk ?? 0,
            $row->kepadatan_penduduk ?? 0,
            (int) $row->jumlah_faskes,
            (int) $row->jumlah_tenaga_medis,
            $row->aksesibilitas !== null ? (float) $row->aksesibilitas : '-',
            $row->leaving_flow !== null ? round((float) $row->leaving_flow, 6) : '-',
            $row->entering_flow !== null ? round((float) $row->entering_flow, 6) : '-',
            $row->net_flow !== null ? round((float) $row->net_flow, 6) : '-',
        ];
    }
}
