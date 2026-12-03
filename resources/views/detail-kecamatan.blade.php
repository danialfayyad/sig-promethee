@extends('layouts.app-public')

@section('title', 'Detail Kecamatan ' . ($kecamatan->nama_kecamatan ?? '') . ' - Kabupaten Probolinggo')

@section('content')

    {{-- HEADER --}}
    <section class="relative py-14">
        <div class="max-w-7xl mx-auto px-6">

            <a href="{{ route('home') }}#map-section" class="reveal is-visible inline-flex items-center gap-1.5 text-sm font-medium text-ink/50 hover:text-teal-dark transition-colors mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Peta Utama
            </a>

            <div class="reveal is-visible flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="chip mb-4"><span class="chip-dot"></span>Detail Kecamatan</span>
                    <h1 class="font-display text-4xl md:text-5xl font-extrabold text-ink mt-4">
                        {{ $kecamatan->nama_kecamatan ?? 'Nama Kecamatan' }}
                    </h1>
                    <p class="text-ink-soft mt-3 max-w-xl">
                        Nilai kriteria penilaian dan hasil perhitungan PROMETHEE II untuk wilayah ini.
                    </p>
                </div>

                @if(isset($kecamatan->rank))
                    <div class="glass rounded-2xl px-6 py-4 text-center shrink-0">
                        <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data">Peringkat Prioritas</p>
                        <p class="font-mono-data text-4xl font-bold text-coral mt-1">#{{ $kecamatan->rank }}</p>
                        <p class="text-xs text-ink/45 mt-1">dari 24 kecamatan</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 5 KRITERIA PENILAIAN --}}
    <section class="relative">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="reveal font-display text-xl font-bold text-ink mb-5 flex items-center gap-2">
                <span class="text-teal-dark">📋</span> Nilai Kriteria Penilaian
            </h2>

            @php $weights = config('promethee.weights'); @endphp
            <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

                <div class="reveal stat-card glass rounded-2xl p-5">
                    <div class="stat-icon bg-teal/10 mb-3">
                        <svg class="w-4.5 h-4.5 text-teal" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                    </div>
                    <p class="text-ink/55 text-sm">Jumlah Penduduk</p>
                    <h3 class="font-mono-data text-2xl font-semibold text-teal mt-1">
                        {{ isset($kecamatan->jumlah_penduduk) ? number_format($kecamatan->jumlah_penduduk, 0, ',', '.') : '-' }}
                    </h3>
                    <p class="text-xs text-ink/40 mt-1">jiwa · bobot {{ number_format($weights['jumlah_penduduk'] ?? 0.20, 2) }}</p>
                </div>

                <div class="reveal stat-card glass rounded-2xl p-5" style="transition-delay:.05s">
                    <div class="stat-icon bg-teal/10 mb-3">
                        <svg class="w-4.5 h-4.5 text-teal" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4V4zM4 10h16M10 4v16"/>
                        </svg>
                    </div>
                    <p class="text-ink/55 text-sm">Kepadatan Penduduk</p>
                    <h3 class="font-mono-data text-2xl font-semibold text-teal mt-1">
                        {{ isset($kecamatan->kepadatan_penduduk) ? number_format($kecamatan->kepadatan_penduduk, 1, ',', '.') : '-' }}
                    </h3>
                    <p class="text-xs text-ink/40 mt-1">jiwa/km² · bobot {{ number_format($weights['kepadatan_penduduk'] ?? 0.15, 2) }}</p>
                </div>

                <div class="reveal stat-card glass rounded-2xl p-5" style="transition-delay:.1s">
                    <div class="stat-icon bg-coral/10 mb-3">
                        <svg class="w-4.5 h-4.5 text-coral" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                        </svg>
                    </div>
                    <p class="text-ink/55 text-sm">Jumlah Faskes</p>
                    <h3 class="font-mono-data text-2xl font-semibold text-coral mt-1">
                        {{ $kecamatan->jumlah_faskes ?? '-' }}
                    </h3>
                    <p class="text-xs text-ink/40 mt-1">unit · bobot {{ number_format($weights['jumlah_faskes'] ?? 0.25, 2) }}</p>
                </div>

                <div class="reveal stat-card glass rounded-2xl p-5" style="transition-delay:.15s">
                    <div class="stat-icon bg-leaf/10 mb-3">
                        <svg class="w-4.5 h-4.5 text-leaf" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21v-1a8 8 0 0116 0v1"/>
                        </svg>
                    </div>
                    <p class="text-ink/55 text-sm">Jumlah Tenaga Medis</p>
                    <h3 class="font-mono-data text-2xl font-semibold text-leaf mt-1">
                        {{ $kecamatan->jumlah_tenaga_medis ?? '-' }}
                    </h3>
                    <p class="text-xs text-ink/40 mt-1">orang · bobot {{ number_format($weights['jumlah_tenaga_medis'] ?? 0.20, 2) }}</p>
                </div>

                <div class="reveal stat-card glass rounded-2xl p-5" style="transition-delay:.2s">
                    <div class="stat-icon bg-amber/10 mb-3">
                        <svg class="w-4.5 h-4.5 text-amber" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </div>
                    <p class="text-ink/55 text-sm">Aksesibilitas Wilayah</p>
                    <h3 class="font-mono-data text-2xl font-semibold text-amber mt-1">
                        {{ isset($kecamatan->aksesibilitas) ? number_format($kecamatan->aksesibilitas, 2, ',', '.') : '-' }}
                    </h3>
                    <p class="text-xs text-ink/40 mt-1">km ke puskesmas · bobot {{ number_format($weights['aksesibilitas'] ?? 0.20, 2) }}</p>
                </div>

            </div>
        </div>
    </section>

    {{-- HASIL PERHITUNGAN PROMETHEE --}}
    <section class="relative py-14">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="reveal font-display text-xl font-bold text-ink mb-2 flex items-center gap-2">
                <span class="text-coral">Φ</span> Hasil Perhitungan PROMETHEE II
            </h2>
            <p class="reveal text-sm text-ink/50 mb-6 max-w-2xl">
                Leaving flow (Φ⁺) mengukur seberapa unggul kecamatan ini dibanding kecamatan lain,
                entering flow (Φ⁻) mengukur seberapa kalah, dan net flow (Φ) adalah selisih keduanya
                yang menentukan peringkat akhir.
            </p>

            <div class="grid md:grid-cols-3 gap-6">

                <div class="reveal glass panel-card rounded-2xl p-6 text-center">
                    <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data mb-2">Leaving Flow (Φ⁺)</p>
                    <h3 class="font-mono-data text-4xl font-bold text-teal-dark">
                        {{ isset($kecamatan->leaving_flow) ? number_format($kecamatan->leaving_flow, 4) : '-' }}
                    </h3>
                    <p class="text-xs text-ink/45 mt-2">Rata-rata preferensi wilayah ini mengungguli wilayah lain</p>
                </div>

                <div class="reveal glass panel-card rounded-2xl p-6 text-center" style="transition-delay:.05s">
                    <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data mb-2">Entering Flow (Φ⁻)</p>
                    <h3 class="font-mono-data text-4xl font-bold text-coral">
                        {{ isset($kecamatan->entering_flow) ? number_format($kecamatan->entering_flow, 4) : '-' }}
                    </h3>
                    <p class="text-xs text-ink/45 mt-2">Rata-rata preferensi wilayah lain mengungguli wilayah ini</p>
                </div>

                <div class="reveal glass panel-card rounded-2xl p-6 text-center" style="transition-delay:.1s">
                    <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data mb-2">Net Flow (Φ)</p>
                    <h3 class="font-mono-data text-4xl font-bold text-ink">
                        {{ isset($kecamatan->net_flow) ? number_format($kecamatan->net_flow, 4) : '-' }}
                    </h3>
                    <p class="text-xs text-ink/45 mt-2">Φ⁺ − Φ⁻ · dasar peringkat PROMETHEE II</p>
                </div>

            </div>

            @if(!isset($kecamatan->net_flow))
                <div class="reveal glass rounded-2xl p-6 text-center text-ink/40 text-sm mt-6">
                    Hasil perhitungan PROMETHEE untuk kecamatan ini belum tersedia.
                </div>
            @endif

        </div>
    </section>

@endsection