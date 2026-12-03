@extends('layouts.app-public')

@section('title', 'SIG Fasilitas Kesehatan - Kabupaten Probolinggo')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css">
<style>.marker-cluster-small{background:rgba(13,140,126,.2)}.marker-cluster-small div{background:rgba(13,140,126,.85);color:#fff}.marker-cluster-medium{background:rgba(232,162,61,.2)}.marker-cluster-medium div{background:rgba(232,162,61,.9);color:#fff}.marker-cluster-large{background:rgba(232,96,74,.2)}.marker-cluster-large div{background:rgba(232,96,74,.9);color:#fff}</style>
@endpush
@section('content')

    {{-- Hero --}}
    <section class="relative pt-14 pb-16 px-6 overflow-hidden">

        <!-- Animated GIS route + floating facility markers -->
        <div class="hero-visual">
            <svg class="hero-route" viewBox="0 0 1200 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path id="heroRoutePath" d="M -50 160 C 180 40, 420 200, 650 100 S 1040 30, 1260 130"
                      fill="none" stroke="#CFEAE5" stroke-width="3" stroke-dasharray="2 14" stroke-linecap="round"/>
                <circle r="7" fill="#076358">
                    <animateMotion dur="9s" repeatCount="indefinite" rotate="auto">
                        <mpath href="#heroRoutePath"/>
                    </animateMotion>
                </circle>
            </svg>

            <div class="floating-badge fb-1 hidden lg:block">
                <span class="fb-ping"></span>
                <span class="fb-core">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12"/>
                        <rect x="4" y="4" width="16" height="16" rx="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>

            <div class="floating-badge fb-2 hidden lg:block">
                <span class="fb-ping"></span>
                <span class="fb-core">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8"/>
                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>

            <div class="floating-badge fb-3 hidden lg:block">
                <span class="fb-ping"></span>
                <span class="fb-core">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 11h.01M15 11h.01"/>
                    </svg>
                </span>
            </div>

            <div class="floating-badge fb-4 hidden lg:block">
                <span class="fb-ping"></span>
                <span class="fb-core">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.1-7-11a7 7 0 0114 0c0 4.9-7 11-7 11z"/>
                        <circle cx="12" cy="10" r="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="relative max-w-5xl mx-auto text-center z-10">

            <span class="reveal is-visible chip text-xs mb-7">
                <span class="chip-dot"></span>
                Kabupaten Probolinggo · 24 Kecamatan
            </span>

            <h1 class="reveal is-visible hero-title font-display font-extrabold text-ink">
                Peta Prioritas
                <span class="block gradient-text">Peningkatan Fasilitas Kesehatan</span>
            </h1>

            <p class="reveal is-visible mt-7 text-lg text-ink-soft max-w-xl mx-auto" style="transition-delay:.1s">
                Setiap kecamatan diberi warna berdasarkan hasil perankingan
                <em>net flow</em> PROMETHEE II — semakin pekat warnanya,
                semakin tinggi prioritas peningkatan fasilitas kesehatannya.
            </p>

            {{-- Search kecamatan — supaya user tidak perlu klik satu-satu di peta --}}
            <div class="reveal is-visible mt-9 max-w-lg mx-auto relative" style="transition-delay:.15s">
                <form action="#map-section" method="GET" class="flex items-center gap-2 glass rounded-full p-2 pl-5" onsubmit="return false">
                    <svg class="w-4 h-4 text-ink/40 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input
                        type="text"
                        name="kecamatan"
                        id="searchKecamatan"
                        autocomplete="off"
                        placeholder="Cari nama kecamatan… misal Kraksaan, Sukapura"
                        class="flex-1 bg-transparent border-0 outline-none text-sm text-ink placeholder:text-ink/35 py-1.5"
                    >
                    <button type="submit" class="cta-btn text-sm font-semibold px-5 py-2 rounded-full shrink-0">
                        Cari
                    </button>
                </form>
                <div id="searchSuggest" class="hidden absolute left-0 right-0 mt-2 bg-white rounded-2xl border border-[var(--line)] shadow-xl overflow-hidden z-20"></div>
                <p class="text-xs text-ink/40 mt-2">24 kecamatan tersedia — hasil akan disorot langsung di peta</p>
            </div>

            <div class="reveal is-visible mt-8 flex flex-wrap items-center justify-center gap-4" style="transition-delay:.2s">
                <a href="#map-section" class="cta-btn inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold">
                    Lihat Peta Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </a>

                <a href="{{ route('dashboard.user') }}" class="cta-ghost inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-ink font-medium">
                    Lihat Hasil PROMETHEE
                </a>
            </div>

        </div>

        <div class="reveal is-visible mt-16 marquee-wrap" style="transition-delay:.3s">
            <div class="marquee-track">
                <span class="dot">KRAKSAAN</span><span class="dot">SUKAPURA</span><span class="dot">SUMBER</span><span class="dot">DRINGU</span><span class="dot">PAJARAKAN</span><span class="dot">TONGAS</span><span class="dot">LUMBANG</span><span class="dot">SUKAPURA</span><span class="dot">LEC EGES</span><span class="dot">GADING</span><span class="dot">MARON</span><span class="dot">TIRIS</span>
                <span class="dot">KRAKSAAN</span><span class="dot">SUKAPURA</span><span class="dot">SUMBER</span><span class="dot">DRINGU</span><span class="dot">PAJARAKAN</span><span class="dot">TONGAS</span><span class="dot">LUMBANG</span><span class="dot">SUKAPURA</span><span class="dot">LEC EGES</span><span class="dot">GADING</span><span class="dot">MARON</span><span class="dot">TIRIS</span>
            </div>
        </div>

    </section>

    {{-- MAP (centerpiece / landing view) --}}
    <section id="map-section" class="relative py-16 px-6">
        <div class="max-w-7xl mx-auto">

            <div class="reveal text-center mb-8">
                <span class="chip text-xs mb-4"><span class="chip-dot"></span>Peta Interaktif · Hasil PROMETHEE II</span>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-ink mt-5">
                    Peta Wilayah Prioritas Peningkatan Fasilitas Kesehatan
                </h2>
                <p class="text-ink/55 mt-2 max-w-2xl mx-auto">
                    Seluruh 24 kecamatan diwarnai berdasarkan skor net flow (Φ) hasil PROMETHEE II.
                    Klik kecamatan mana pun untuk melihat data lengkapnya.
                </p>
            </div>

            <div class="reveal map-panel glass rounded-3xl overflow-hidden">

                <div class="border-b border-ink/10 px-6 py-4 flex flex-wrap justify-between items-center gap-3">
                    <h2 class="font-display font-semibold text-lg text-ink">Peta Choropleth Net Flow (Φ)</h2>
                    <span class="badge-live px-3 py-1 rounded-full bg-teal/10 text-teal-dark text-sm font-medium">Live Data</span>
                </div>

                {{-- Legenda + filter faskes --}}
                <div class="px-6 py-4 border-b border-ink/10">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex-1 min-w-[220px]">
                            <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data mb-2">Skala Prioritas (Net Flow Φ)</p>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-ink/50 shrink-0">Rendah</span>
                                <div class="flex-1 h-2.5 rounded-full" style="background:linear-gradient(90deg, var(--teal), var(--leaf), var(--amber), var(--coral));"></div>
                                <span class="text-xs text-ink/50 shrink-0">Tinggi</span>
                            </div>
                            <p class="text-xs text-ink/40 mt-2">Coral = prioritas tertinggi · Teal = sudah terlayani. Klik wilayah di peta untuk detail.</p>
                        </div>
                        <div class="shrink-0">
                            <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data mb-2">Filter Faskes <span id="faskesCount" class="normal-case text-ink/40"></span></p>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" data-filter-jenis="all" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-[var(--line)] bg-[var(--teal)] text-white">Semua</button>
                                <button type="button" data-filter-jenis="Puskesmas" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-[var(--line)] bg-white text-slate-600">Puskesmas</button>
                                <button type="button" data-filter-jenis="Rumah Sakit Umum" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-[var(--line)] bg-white text-slate-600">RS</button>
                                <button type="button" data-filter-jenis="Klinik Pratama" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-[var(--line)] bg-white text-slate-600">Klinik Pratama</button>
                                <button type="button" data-filter-jenis="Klinik Utama" class="px-3 py-1.5 rounded-full text-xs font-semibold border border-[var(--line)] bg-white text-slate-600">Klinik Utama</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-4">

                    <div class="lg:col-span-3 relative">
                        <div id="map" data-map-height="620px"></div>
                        <div id="loadingMap">
                            <div class="text-center">
                                <svg class="animate-spin h-10 w-10 mx-auto text-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                </svg>
                                <p class="mt-3 text-ink-soft font-medium">Memuat data peta...</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-l border-ink/10 p-6">
                        <h2 class="font-display text-xl font-bold mb-6 text-ink">Informasi Kecamatan</h2>

                        <div class="space-y-5">
                            <div>
                                <label class="text-xs uppercase tracking-wide text-ink/40 font-mono-data">Nama Kecamatan</label>
                                <p id="infoNama" class="info-value font-semibold text-lg text-ink">Klik salah satu kecamatan</p>
                            </div>
                            <div>
                                <label class="text-xs uppercase tracking-wide text-ink/40 font-mono-data">Skor Net Flow (Φ)</label>
                                <p id="infoNetFlow" class="info-value font-semibold font-mono-data text-ink/80">-</p>
                            </div>
                            <div>
                                <label class="text-xs uppercase tracking-wide text-ink/40 font-mono-data">Peringkat Prioritas</label>
                                <p id="infoRank" class="info-value font-semibold font-mono-data text-ink/80">-</p>
                            </div>
                        </div>

                        {{-- Tombol menuju halaman detail lengkap kecamatan --}}
                        <a id="btnDetailKecamatan"
                        href="#"
                        class="cta-btn hidden mt-6 w-full items-center justify-center gap-2 px-5 py-3 rounded-full font-semibold text-sm">
                            Lihat Detail Lengkap
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <p id="hintBelumPilih" class="text-xs text-ink/40 mt-4 text-center">
                            Klik salah satu wilayah pada peta untuk melihat detailnya
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- STAT --}}
    <section class="relative max-w-7xl mx-auto px-6 py-4">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

            <div class="reveal stat-card glass rounded-3xl p-6">
                <div class="stat-icon bg-teal/10 mb-4">
                    <svg class="w-5 h-5 text-teal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <p class="text-ink/55 text-sm">Total Kecamatan</p>
                <h2 id="totalKecamatan" class="font-mono-data text-3xl font-semibold text-teal mt-1">0</h2>
            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.05s">
                <div class="stat-icon bg-teal/10 mb-4">
                    <svg class="w-5 h-5 text-teal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 11h.01M15 11h.01M9 15h.01M15 15h.01"/>
                    </svg>
                </div>
                <p class="text-ink/55 text-sm">Total Faskes</p>
                <h2 id="totalFaskes" class="font-mono-data text-3xl font-semibold text-teal mt-1">0</h2>
            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.1s">
                <div class="stat-icon bg-coral/10 mb-4">
                    <svg class="w-5 h-5 text-coral" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12"/>
                        <rect x="4" y="4" width="16" height="16" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="text-ink/55 text-sm">Rumah Sakit</p>
                <h2 id="rumahSakit" class="font-mono-data text-3xl font-semibold text-coral mt-1">0</h2>
            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.15s">
                <div class="stat-icon bg-leaf/10 mb-4">
                    <svg class="w-5 h-5 text-leaf" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8" />
                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="text-ink/55 text-sm">Puskesmas</p>
                <h2 id="puskesmas" class="font-mono-data text-3xl font-semibold text-leaf mt-1">0</h2>
            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.2s">
                <div class="stat-icon bg-amber/10 mb-4">
                    <svg class="w-5 h-5 text-amber" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 3v4M17 5h4M3 12l1.5-4.5L9 6l-4.5-1.5L3 0M3 21l7-4 7 4V10l-7-4-7 4v11z"/>
                    </svg>
                </div>
                <p class="text-ink/55 text-sm">Klinik</p>
                <h2 id="klinik" class="font-mono-data text-3xl font-semibold text-amber mt-1">0</h2>
            </div>

        </div>
    </section>

    {{-- RINGKASAN PRIORITAS (pelengkap naratif dari peta, bukan pengulangan) --}}
    <section class="relative max-w-7xl mx-auto px-6 pb-20">

        <div class="reveal flex items-center justify-between mb-6 flex-wrap gap-3">
            <h2 class="font-display text-2xl md:text-3xl font-bold text-ink flex items-center gap-2">
                <span class="text-coral">📊</span> Ringkasan <span class="text-coral">Prioritas</span> Wilayah
            </h2>
            <a href="{{ route('dashboard.user') }}" class="inline-flex items-center gap-1 text-sm font-medium text-teal-dark hover:text-teal transition-colors">
                Lihat Semua Hasil PROMETHEE
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="reveal glass rounded-3xl overflow-hidden">
            <div class="px-6 py-4 flex items-center gap-2" style="background:linear-gradient(90deg, var(--coral), var(--amber));">
                <span class="text-white font-display font-semibold">🔺 5 Kecamatan dengan Prioritas Peningkatan Tertinggi</span>
            </div>
            <div class="divide-y divide-ink/10">
                @forelse ($prioritasTertinggi ?? [] as $item)
                    <div class="p-5 hover:bg-coral/5 transition-colors flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-ink">{{ $item->nama_kecamatan }}</h3>
                            <p class="text-sm text-ink/55 mt-1">
                                Skor net flow (Φ): <span class="font-mono-data font-semibold text-coral">{{ number_format($item->net_flow, 3) }}</span>
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-coral/10 text-coral text-xs font-semibold shrink-0">Peringkat #{{ $item->peringkat }}</span>
                    </div>
                @empty
                    <div class="p-8 text-center text-ink/40 text-sm">
                        Hasil perhitungan PROMETHEE belum tersedia untuk seluruh kecamatan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- INFO --}}
    <section class="relative max-w-7xl mx-auto px-6 pb-24">
        <div class="grid md:grid-cols-4 gap-5">

            <div class="reveal info-card glass rounded-2xl p-5">
                <h3 class="font-display font-semibold text-coral flex items-center gap-2">
                    <span class="text-lg">🏥</span> Rumah Sakit
                </h3>
                <p class="text-sm text-ink/55 mt-2">Seluruh rumah sakit di Kabupaten Probolinggo.</p>
            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.05s">
                <h3 class="font-display font-semibold text-leaf flex items-center gap-2">
                    <span class="text-lg">🟢</span> Puskesmas
                </h3>
                <p class="text-sm text-ink/55 mt-2">Seluruh puskesmas aktif.</p>
            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.1s">
                <h3 class="font-display font-semibold text-amber flex items-center gap-2">
                    <span class="text-lg">🟠</span> Klinik
                </h3>
                <p class="text-sm text-ink/55 mt-2">Klinik pratama dan utama.</p>
            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.15s">
                <h3 class="font-display font-semibold text-teal-dark flex items-center gap-2">
                    <span class="text-lg">📍</span> Kecamatan
                </h3>
                <p class="text-sm text-ink/55 mt-2">Wilayah administrasi Kabupaten Probolinggo.</p>
            </div>

        </div>
    </section>

@endsection