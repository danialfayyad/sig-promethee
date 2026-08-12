@extends('admin.layouts.app')

@section('title', 'Data Kriteria Penilaian')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">
        Data Kriteria Penilaian
    </h1>
    <p class="text-slate-500 mt-1 text-sm">
        Nilai kriteria PROMETHEE per kecamatan untuk perhitungan prioritas wilayah.
    </p>
</div>

<form method="GET" class="mb-6">
    <div class="relative">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kecamatan..."
            class="w-full bg-white border border-[var(--line)] rounded-xl pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
</form>

<div class="bg-white rounded-2xl border border-[var(--line)] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-[var(--line)] text-slate-500 text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-4 w-16 text-center">No</th>
                    <th class="p-4 text-left">Kecamatan</th>
                    <th class="p-4 text-right">Jml Penduduk</th>
                    <th class="p-4 text-right">Kepadatan Jiwa/KM2</th>
                    <th class="p-4 text-right">Jml Faskes</th>
                    <th class="p-4 text-right">Tenaga Medis</th>
                    <th class="p-4 text-right">Aksesibilitas</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--line)] text-sm text-[var(--ink)]">
                @forelse($kecamatans as $item)
                    @php $aksesibilitas = $item->kriteriaPenilaian->aksesibilitas ?? null; @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-4 text-center font-mono-data text-slate-400">
                            {{ $loop->iteration + ($kecamatans->currentPage()-1)*$kecamatans->perPage() }}
                        </td>
                        <td class="p-4 font-medium">{{ $item->WADMKC }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->jumlah_penduduk ?? '-' }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->kepadatan_penduduk ?? '-' }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->fasilitas_kesehatan_count }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->fasilitas_kesehatan_sum_jumlah_tenaga_medis ?? 0 }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $aksesibilitas ?? '-' }}</td>
                        <td class="p-4 text-center">
                            @if($aksesibilitas !== null)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Terisi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Belum Diisi
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.kriteria.edit', $item->id) }}"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-[var(--teal)] hover:text-white text-slate-600 rounded-lg text-xs font-medium transition-all">
                                {{ $aksesibilitas !== null ? 'Edit' : 'Isi Data' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-slate-400">
                            Tidak ada data kecamatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kecamatans->hasPages())
        <div class="p-4 border-t border-[var(--line)] bg-slate-50">
            {{ $kecamatans->links() }}
        </div>
    @endif
</div>

@endsection