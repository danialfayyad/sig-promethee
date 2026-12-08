@extends('layouts.app-public')

@section('title', 'Informasi Kecamatan ' . ($kecamatan->nama_kecamatan ?? '') . ' - Kabupaten Probolinggo')

@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-6">
        <div class="flex flex-wrap items-center gap-4 text-sm font-semibold mb-4">
            <a href="{{ route('home') }}#map-section" class="inline-flex items-center gap-1.5 text-teal-dark hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Peta Utama
            </a>
            <span class="text-ink-soft">/</span>
            <a href="{{ route('kecamatan.ranking') }}" class="text-ink-soft hover:text-teal-dark hover:underline">
                Peringkat Kecamatan
            </a>
        </div>

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-teal-dark font-semibold mb-2">
                    Profil Layanan Kesehatan Wilayah
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink">
                    Kecamatan {{ $kecamatan->nama_kecamatan ?? '-' }}
                </h1>
                <p class="text-ink-soft mt-2 max-w-xl text-sm sm:text-base">
                    Gambaran kondisi penduduk, ketersediaan fasilitas, tenaga medis, serta status prioritas peningkatan layanan kesehatan.
                </p>
            </div>

            @if(isset($kecamatan->rank))
                <div class="surface-card rounded-xl px-5 py-3.5 text-center shrink-0">
                    <p class="text-xs text-ink-soft font-medium">Urutan Prioritas</p>
                    <p class="font-mono-data text-3xl font-bold text-[#C43B27] mt-0.5">#{{ $kecamatan->rank }}</p>
                    <p class="text-xs text-ink-soft">dari {{ $kecamatan->total_kecamatan ?? 24 }} kecamatan</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Status Prioritas Sederhana untuk Masyarakat --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-2">
        @if(isset($kecamatan->net_flow))
            @php
                $perluPeningkatan = $kecamatan->net_flow > 0;
            @endphp
            <div class="surface-card rounded-xl p-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-ink-soft font-medium">Status Prioritas Peningkatan</p>
                    <p class="font-display text-xl font-bold mt-1 {{ $perluPeningkatan ? 'text-[#C43B27]' : 'text-[#15803D]' }}">
                        {{ $perluPeningkatan ? 'Prioritas Peningkatan Layanan' : 'Layanan Kesehatan Cukup Terlayani' }}
                    </p>
                    <p class="text-sm text-ink-soft mt-1 max-w-2xl">
                        {{ $perluPeningkatan
                            ? 'Berdasarkan perbandingan penduduk, jumlah fasilitas, tenaga medis, dan jarak akses, kecamatan ini termasuk wilayah yang lebih membutuhkan peningkatan fasilitas kesehatan.'
                            : 'Berdasarkan perbandingan penduduk, jumlah fasilitas, tenaga medis, dan jarak akses, ketersediaan layanan di kecamatan ini relatif lebih memadai dibanding rata-rata wilayah lain.' }}
                    </p>
                </div>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 {{ $perluPeningkatan ? 'bg-red-50 text-[#C43B27]' : 'bg-emerald-50 text-[#15803D]' }}">
                    {{ $perluPeningkatan ? 'Perlu Prioritas' : 'Cukup Terlayani' }}
                </span>
            </div>
        @else
            <div class="surface-card rounded-xl p-5 text-sm text-ink-soft">
                Penilaian prioritas untuk kecamatan ini belum tersedia.
            </div>
        @endif
    </section>

    {{-- Data Kondisi Wilayah (5 Faktor Utama) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <h2 class="font-display text-lg sm:text-xl font-bold text-ink mb-4">
            Kondisi Kependudukan &amp; Layanan Kesehatan
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 sm:gap-4">

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Jumlah Penduduk</p>
                <p class="font-mono-data text-2xl font-bold text-teal-dark mt-1">
                    {{ isset($kecamatan->jumlah_penduduk) ? number_format($kecamatan->jumlah_penduduk, 0, ',', '.') : '-' }}
                </p>
                <p class="text-xs text-ink-soft mt-1">jiwa</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Kepadatan Penduduk</p>
                <p class="font-mono-data text-2xl font-bold text-teal-dark mt-1">
                    {{ isset($kecamatan->kepadatan_penduduk) ? number_format($kecamatan->kepadatan_penduduk, 1, ',', '.') : '-' }}
                </p>
                <p class="text-xs text-ink-soft mt-1">jiwa per km²</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Jumlah Fasilitas</p>
                <p class="font-mono-data text-2xl font-bold text-[#C43B27] mt-1">
                    {{ $kecamatan->jumlah_faskes ?? '-' }}
                </p>
                <p class="text-xs text-ink-soft mt-1">rumah sakit, puskesmas, klinik</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Tenaga Medis</p>
                <p class="font-mono-data text-2xl font-bold text-[#15803D] mt-1">
                    {{ $kecamatan->jumlah_tenaga_medis ?? '-' }}
                </p>
                <p class="text-xs text-ink-soft mt-1">orang</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5 col-span-2 md:col-span-1">
                <p class="text-ink-soft text-xs font-medium">Jarak ke Puskesmas</p>
                <p class="font-mono-data text-2xl font-bold text-[#B45309] mt-1">
                    {{ isset($kecamatan->aksesibilitas) ? number_format($kecamatan->aksesibilitas, 2, ',', '.') : '-' }}
                </p>
                <p class="text-xs text-ink-soft mt-1">km rata-rata</p>
            </div>

        </div>
    </section>

    {{-- Daftar Fasilitas Kesehatan di Kecamatan --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-2 pb-14">
        <div class="surface-card rounded-xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-line flex items-center justify-between gap-3">
                <h2 class="font-display text-lg font-bold text-ink">
                    Daftar Fasilitas Kesehatan di {{ $kecamatan->nama_kecamatan }}
                </h2>
                <span class="text-xs font-mono-data text-ink-soft">{{ ($faskesList ?? collect())->count() }} unit</span>
            </div>

            <div class="divide-y divide-line">
                @forelse($faskesList ?? [] as $f)
                    <div class="px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-sm text-ink">{{ $f->nama_faskes }}</p>
                            <p class="text-xs text-ink-soft mt-0.5">{{ $f->jenis ?? 'Fasilitas Kesehatan' }}</p>
                        </div>
                        <div class="text-xs text-ink-soft">
                            @if($f->ikut_puskesmas_induk)
                                Tenaga Medis: <span class="font-medium text-ink">Mengikuti Puskesmas induk</span>
                            @else
                                Tenaga Medis: <strong class="font-mono-data text-ink">{{ $f->jumlah_tenaga_medis ?? 0 }} orang</strong>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-ink-soft">
                        Belum ada fasilitas kesehatan yang tercatat pada kecamatan ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
