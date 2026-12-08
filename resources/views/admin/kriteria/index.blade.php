@extends('admin.layouts.app')

@section('title', 'Data Kriteria Penilaian')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">
        Data Kriteria Penilaian
    </h1>
    <p class="text-ink-soft mt-1 text-sm">
        Ringkasan 5 kriteria PROMETHEE II per kecamatan. Penduduk, faskes, dan nakes dihitung otomatis; aksesibilitas diisi per kecamatan.
    </p>
</div>

<form method="GET" class="mb-6">
    <div class="relative max-w-md">
        <label for="searchKriteria" class="sr-only">Cari nama kecamatan</label>
        <input id="searchKriteria" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kecamatan..."
               class="w-full min-h-[44px] bg-paper border border-line rounded-lg pl-10 pr-4 py-2 text-sm text-ink placeholder:text-ink-soft/70 focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ink-soft">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
</form>

<div class="bg-paper rounded-xl border border-line overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-mint border-b border-line text-ink-soft text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-3.5 w-14 text-center">No</th>
                    <th class="p-3.5 text-left">Kecamatan</th>
                    <th class="p-3.5 text-right">Penduduk</th>
                    <th class="p-3.5 text-right">Kepadatan</th>
                    <th class="p-3.5 text-right">Faskes</th>
                    <th class="p-3.5 text-right">Nakes</th>
                    <th class="p-3.5 text-right">Akses (km)</th>
                    <th class="p-3.5 text-center">Status</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm text-ink">
                @forelse($kecamatans as $item)
                    @php $aksesibilitas = $item->kriteriaPenilaian->aksesibilitas ?? null; @endphp
                    <tr class="hover:bg-mint/40 transition-colors">
                        <td class="p-3.5 text-center font-mono-data text-ink-soft">
                            {{ $loop->iteration + ($kecamatans->currentPage() - 1) * $kecamatans->perPage() }}
                        </td>
                        <td class="p-3.5 font-semibold">{{ $item->WADMKC }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->jumlah_penduduk ?? '-' }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->kepadatan_penduduk ?? '-' }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->fasilitas_kesehatan_count }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->fasilitas_kesehatan_sum_jumlah_tenaga_medis ?? 0 }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $aksesibilitas ?? '-' }}</td>
                        <td class="p-3.5 text-center">
                            @if($aksesibilitas !== null)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-[#15803D] text-xs font-semibold">
                                    Terisi
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-[#92400E] text-xs font-semibold">
                                    Belum Diisi
                                </span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center">
                            <a href="{{ route('admin.kriteria.edit', $item->id) }}"
                               class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-mint hover:bg-teal-dark hover:text-white text-teal-dark border border-line rounded-lg text-xs font-semibold transition-colors">
                                {{ $aksesibilitas !== null ? 'Edit' : 'Isi Data' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-ink-soft">
                            Tidak ada data kecamatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kecamatans->hasPages())
        <div class="p-4 border-t border-line bg-mint/40">
            {{ $kecamatans->links() }}
        </div>
    @endif
</div>

@endsection
