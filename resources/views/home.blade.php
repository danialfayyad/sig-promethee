@extends('layouts.app-public')

@section('title', 'Peta Layanan Kesehatan Kabupaten Probolinggo')

@section('content')

    {{-- Hero & Pencarian Kecamatan --}}
    <section class="border-b border-line bg-paper">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            <div class="grid lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7">
                    <p class="text-xs uppercase tracking-wider text-teal-dark font-semibold mb-2">
                        Kabupaten Probolinggo · 24 Kecamatan
                    </p>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-bold text-ink leading-tight">
                        Peta Prioritas Peningkatan Fasilitas Kesehatan
                    </h1>
                    <p class="mt-3 text-base text-ink-soft max-w-2xl leading-relaxed">
                        Lihat lokasi rumah sakit, puskesmas, dan klinik di seluruh kecamatan Kabupaten Probolinggo, serta wilayah mana saja yang paling membutuhkan peningkatan layanan kesehatan.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <a href="#map-section"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white text-sm font-semibold transition-colors">
                            Lihat Peta Wilayah
                        </a>
                        <a href="{{ route('kecamatan.ranking') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg border border-line bg-mint hover:bg-teal-light/50 text-ink text-sm font-semibold transition-colors">
                            Daftar Peringkat Kecamatan
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-xl border border-line bg-mint p-4 sm:p-5">
                        <p class="font-display font-semibold text-sm text-ink mb-2">
                            Cari Kecamatan di Peta
                        </p>
                        <div class="relative">
                            <form action="#map-section" method="GET" class="flex items-center gap-2 bg-paper border border-line rounded-lg p-1.5 pl-3 focus-within:border-teal-dark focus-within:ring-2 focus-within:ring-teal-dark/20" onsubmit="return false">
                                <label for="searchKecamatan" class="sr-only">Cari nama kecamatan</label>
                                <svg class="w-4 h-4 text-ink-soft shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                                </svg>
                                <input
                                    type="text"
                                    name="kecamatan"
                                    id="searchKecamatan"
                                    autocomplete="off"
                                    placeholder="Ketik nama kecamatan, misal Kraksaan"
                                    class="flex-1 min-w-0 bg-transparent border-0 outline-none focus:ring-0 text-sm text-ink placeholder:text-ink-soft/70 py-1.5"
                                >
                                <button type="submit"
                                        class="min-h-[40px] px-4 py-2 rounded-md bg-teal-dark hover:bg-teal text-white text-sm font-semibold shrink-0 transition-colors">
                                    Cari
                                </button>
                            </form>
                            <div id="searchSuggest" class="hidden absolute left-0 right-0 mt-1.5 bg-paper rounded-lg border border-line shadow-lg overflow-hidden z-30"></div>
                        </div>
                        <p class="text-xs text-ink-soft mt-2">
                            Pilih nama kecamatan dari pencarian atau klik langsung wilayah di peta.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Peta Sebaran & Prioritas Wilayah --}}
    <section id="map-section" class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-6">
        <div class="surface-card rounded-xl overflow-hidden">

            <div class="border-b border-line px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h2 class="font-display font-bold text-lg sm:text-xl text-ink">
                        Peta Wilayah Prioritas &amp; Sebaran Fasilitas Kesehatan
                    </h2>
                    <p class="text-xs sm:text-sm text-ink-soft mt-0.5">
                        Warna merah menandakan wilayah yang paling membutuhkan peningkatan layanan, warna hijau/biru menandakan layanan lebih memadai.
                    </p>
                </div>
            </div>

            {{-- Tingkat Kebutuhan & Filter Jenis Faskes --}}
            <div class="px-4 sm:px-6 py-3.5 border-b border-line bg-mint/60">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="w-full lg:max-w-md">
                        <p class="text-xs text-ink-soft font-semibold mb-1.5">
                            Tingkat Kebutuhan Peningkatan
                        </p>
                        <div class="flex items-center gap-2.5 w-full">
                            <span class="text-xs font-medium text-ink-soft shrink-0">Cukup Memadai</span>
                            <div class="flex-1 min-w-[120px] h-2.5 rounded-full border border-line" style="background:linear-gradient(90deg, #0D8C7E, #2FAE66, #E8A23D, #E8604A);"></div>
                            <span class="text-xs font-medium text-ink-soft shrink-0">Prioritas Tinggi</span>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-ink-soft font-semibold mb-1.5">
                            Tampilkan Fasilitas <span id="faskesCount" class="font-normal text-ink-soft"></span>
                        </p>
                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter jenis fasilitas kesehatan">
                            <button type="button" data-filter-jenis="all" aria-pressed="true"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-teal-dark text-white transition-colors">
                                Semua
                            </button>
                            <button type="button" data-filter-jenis="Puskesmas" aria-pressed="false"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-paper text-ink-soft hover:bg-mint transition-colors">
                                Puskesmas
                            </button>
                            <button type="button" data-filter-jenis="Puskesmas Pembantu" aria-pressed="false"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-paper text-ink-soft hover:bg-mint transition-colors">
                                Puskesmas Pembantu
                            </button>
                            <button type="button" data-filter-jenis="Rumah Sakit Umum" aria-pressed="false"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-paper text-ink-soft hover:bg-mint transition-colors">
                                Rumah Sakit
                            </button>
                            <button type="button" data-filter-jenis="Klinik Pratama" aria-pressed="false"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-paper text-ink-soft hover:bg-mint transition-colors">
                                Klinik Pratama
                            </button>
                            <button type="button" data-filter-jenis="Klinik Utama" aria-pressed="false"
                                    class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border border-line bg-paper text-ink-soft hover:bg-mint transition-colors">
                                Klinik Utama
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-4">
                <div class="lg:col-span-3 relative">
                    <div id="map" aria-label="Peta interaktif Kabupaten Probolinggo"></div>

                    <div id="loadingMap" class="absolute inset-0 bg-paper/90 flex items-center justify-center z-50" role="status" aria-live="polite">
                        <div class="text-center px-4">
                            <svg class="animate-spin h-9 w-9 mx-auto text-teal-dark" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                            </svg>
                            <p class="mt-3 text-sm text-ink-soft font-medium">Sedang memuat peta wilayah dan lokasi fasilitas kesehatan...</p>
                        </div>
                    </div>

                    <div id="mapErrorState" class="hidden absolute inset-0 bg-paper/95 z-50 items-center justify-center p-6" role="alert">
                        <div class="max-w-sm text-center">
                            <p class="font-display font-bold text-ink text-base">Peta gagal dimuat</p>
                            <p class="text-sm text-ink-soft mt-1">Periksa koneksi internet Anda lalu coba muat ulang.</p>
                            <button type="button" id="retryMapLoad"
                                    class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-teal-dark hover:bg-teal text-white text-sm font-semibold transition-colors">
                                Muat Ulang Peta
                            </button>
                        </div>
                    </div>
                </div>

                <aside class="border-t lg:border-t-0 lg:border-l border-line p-5 sm:p-6 flex flex-col justify-between bg-paper" aria-label="Ringkasan kecamatan terpilih">
                    <div>
                        <h3 class="font-display text-lg font-bold text-ink mb-4">Informasi Kecamatan</h3>

                        <dl class="space-y-4">
                            <div class="pb-3 border-b border-line">
                                <dt class="text-xs text-ink-soft font-medium">Nama Kecamatan</dt>
                                <dd id="infoNama" class="font-semibold text-base text-ink mt-1">Belum ada wilayah dipilih</dd>
                            </div>
                            <div class="pb-3 border-b border-line">
                                <dt class="text-xs text-ink-soft font-medium">Status Prioritas</dt>
                                <dd id="infoNetFlow" class="font-semibold text-ink mt-1">-</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-ink-soft font-medium">Urutan Prioritas</dt>
                                <dd id="infoRank" class="font-semibold font-mono-data text-ink mt-1">-</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6">
                        <a id="btnDetailKecamatan"
                           href="#"
                           class="hidden w-full min-h-[44px] items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white font-semibold text-sm transition-colors">
                            Lihat Informasi Lengkap
                        </a>
                        <p id="hintBelumPilih" class="text-xs text-ink-soft leading-relaxed">
                            Klik salah satu wilayah kecamatan di peta untuk melihat kondisi fasilitas kesehatannya.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Statistik Ringkas Kabupaten --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-4" aria-label="Statistik fasilitas kesehatan">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Total Kecamatan</p>
                <p id="totalKecamatan" class="font-mono-data text-2xl sm:text-3xl font-bold text-teal-dark mt-1">0</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Total Fasilitas</p>
                <p id="totalFaskes" class="font-mono-data text-2xl sm:text-3xl font-bold text-teal-dark mt-1">0</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Rumah Sakit</p>
                <p id="rumahSakit" class="font-mono-data text-2xl sm:text-3xl font-bold text-[#C43B27] mt-1">0</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5">
                <p class="text-ink-soft text-xs font-medium">Puskesmas</p>
                <p id="puskesmas" class="font-mono-data text-2xl sm:text-3xl font-bold text-[#15803D] mt-1">0</p>
            </div>

            <div class="surface-card rounded-xl p-4 sm:p-5 col-span-2 sm:col-span-1">
                <p class="text-ink-soft text-xs font-medium">Klinik</p>
                <p id="klinik" class="font-mono-data text-2xl sm:text-3xl font-bold text-[#B45309] mt-1">0</p>
            </div>

        </div>
    </section>

    {{-- Ringkasan 5 Kecamatan Prioritas Tertinggi --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-4 pb-12">
        <div class="surface-card rounded-xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-ink">
                        5 Kecamatan yang Paling Membutuhkan Peningkatan
                    </h2>
                    <p class="text-xs sm:text-sm text-ink-soft mt-0.5">
                        Diurutkan berdasarkan kebutuhan penduduk, jumlah fasilitas, tenaga medis, dan jarak akses ke puskesmas.
                    </p>
                </div>
                <a href="{{ route('kecamatan.ranking') }}"
                   class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg border border-line bg-mint hover:bg-teal-light/50 text-sm font-semibold text-teal-dark transition-colors">
                    Lihat Semua Kecamatan
                </a>
            </div>

            <div class="divide-y divide-line">
                @forelse ($prioritasTertinggi ?? [] as $item)
                    <div class="px-4 sm:px-6 py-4 hover:bg-mint/60 transition-colors flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#C43B27]/10 text-[#C43B27] font-mono-data text-xs font-bold shrink-0">
                                #{{ $item->peringkat }}
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-semibold text-ink truncate">{{ $item->nama_kecamatan }}</h3>
                                <p class="text-xs sm:text-sm text-ink-soft">
                                    Urutan prioritas ke-{{ $item->peringkat }} untuk peningkatan layanan kesehatan
                                </p>
                            </div>
                        </div>

                        @if(isset($item->id))
                            <a href="{{ route('kecamatan.show', $item->id) }}"
                               class="inline-flex items-center justify-center min-h-[40px] px-3.5 py-2 rounded-lg border border-line bg-paper hover:bg-teal-dark hover:text-white text-teal-dark text-xs font-semibold transition-colors shrink-0">
                                Lihat Detail
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-ink-soft text-sm">
                        Data urutan prioritas kecamatan belum tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
