<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIG Fasilitas Kesehatan - Kabupaten Probolinggo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: { DEFAULT: '#050B10', light: '#0A141C' },
                        navy: { DEFAULT: '#0B1F2A', light: '#123244' },
                        teal: { DEFAULT: '#14E0C4', dark: '#0E7C7A' },
                        amber: { DEFAULT: '#FF9D5C', light: '#FFC08A' },
                        violet: { DEFAULT: '#8B7CFF' },
                    },
                    fontFamily: {
                        display: ['"Space Grotesk"', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --void: #050B10;
            --navy: #0B1F2A;
            --teal: #14E0C4;
            --amber: #FF9D5C;
            --violet: #8B7CFF;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--void);
            color: #EAF2F1;
            overflow-x: hidden;
        }

        h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }

        /* ============ GLOBAL MESH BACKGROUND ============ */
        .mesh-bg { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .blob {
            position: absolute; border-radius: 50%;
            filter: blur(90px);
            opacity: .35;
            animation: floatBlob 18s ease-in-out infinite;
        }
        .blob.b1 { width: 480px; height: 480px; top: -120px; left: -100px; background: var(--teal); animation-duration: 20s; }
        .blob.b2 { width: 420px; height: 420px; top: 30%; right: -140px; background: var(--violet); animation-duration: 24s; animation-delay: -6s; }
        .blob.b3 { width: 380px; height: 380px; bottom: -140px; left: 20%; background: var(--amber); opacity: .22; animation-duration: 26s; animation-delay: -12s; }
        @keyframes floatBlob {
            0%, 100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(40px, -30px) scale(1.08); }
            66% { transform: translate(-30px, 25px) scale(0.95); }
        }
        .noise-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 20%, black 40%, transparent 100%);
        }

        .glass {
            background: rgba(255,255,255,.04);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.08);
        }

        /* ============ NAVBAR ============ */
        .nav-glass {
            background: rgba(5,11,16,.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .nav-link {
            position: relative;
            color: rgba(234,242,241,.65);
            transition: color .25s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0; bottom: -4px;
            width: 0%; height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--teal), var(--amber));
            transition: width .25s ease;
        }
        .nav-link:hover { color: #fff; }
        .nav-link:hover::after { width: 100%; }

        /* official logos */
        .logo-lockup { display: flex; align-items: center; gap: 12px; }
        .logo-lockup img {
            height: 38px; width: auto;
            filter: drop-shadow(0 0 0 rgba(20,224,196,0));
            transition: filter .3s ease, transform .3s ease;
        }
        .logo-lockup img:hover { transform: translateY(-1px) scale(1.04); filter: drop-shadow(0 0 10px rgba(20,224,196,.35)); }
        .logo-divider { width: 1px; height: 28px; background: rgba(255,255,255,.15); }
        .logo-fade-in { animation: logoFadeIn .8s cubic-bezier(.2,.8,.2,1) both; }
        .logo-fade-in.d2 { animation-delay: .12s; }
        @keyframes logoFadeIn {
            from { opacity: 0; transform: translateY(-6px) scale(.92); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* radar logo mark */
        .radar-mark { position: relative; width: 36px; height: 36px; flex-shrink: 0; }
        .radar-ring {
            position: absolute; inset: 0;
            border: 1.5px solid var(--teal);
            border-radius: 50%;
            opacity: 0;
            animation: radarSweep 2.4s ease-out infinite;
        }
        .radar-ring:nth-child(2) { animation-delay: .6s; }
        .radar-ring:nth-child(3) { animation-delay: 1.2s; }
        @keyframes radarSweep {
            0%   { transform: scale(0.3); opacity: 1; }
            100% { transform: scale(1.25); opacity: 0; }
        }
        .radar-core {
            position: absolute; inset: 0; margin: auto;
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--amber);
            box-shadow: 0 0 12px 2px var(--amber);
        }

        /* ============ HERO ============ */
        .chip {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 7px 16px; border-radius: 999px;
            background: rgba(20,224,196,.08);
            border: 1px solid rgba(20,224,196,.3);
            color: var(--teal);
        }
        .chip-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); box-shadow: 0 0 8px 1px var(--teal); animation: blink 1.6s ease-in-out infinite; }
        @keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: .3; } }

        .hero-title {
            font-size: clamp(2.6rem, 6vw, 5rem);
            line-height: 1.02;
            letter-spacing: -.02em;
        }
        .gradient-text {
            background: linear-gradient(100deg, var(--teal) 0%, var(--amber) 55%, var(--violet) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shineText 5s linear infinite;
        }
        @keyframes shineText { to { background-position: 200% center; } }

        /* CTA button */
        .cta-btn {
            position: relative;
            background: linear-gradient(90deg, var(--teal), var(--violet), var(--amber), var(--teal));
            background-size: 300% 100%;
            animation: gradientShift 6s ease infinite;
            box-shadow: 0 0 0 rgba(20,224,196,0);
            transition: box-shadow .3s ease, transform .2s ease;
        }
        .cta-btn:hover { box-shadow: 0 0 34px -4px rgba(20,224,196,.55); transform: translateY(-2px); }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .cta-ghost {
            border: 1px solid rgba(255,255,255,.15);
            transition: border-color .25s ease, background .25s ease;
        }
        .cta-ghost:hover { border-color: rgba(20,224,196,.5); background: rgba(20,224,196,.06); }

        /* ============ MARQUEE TICKER ============ */
        .marquee-wrap { overflow: hidden; white-space: nowrap; -webkit-mask-image: linear-gradient(90deg, transparent, black 8%, black 92%, transparent); mask-image: linear-gradient(90deg, transparent, black 8%, black 92%, transparent); }
        .marquee-track { display: inline-flex; animation: marquee 32s linear infinite; }
        .marquee-track span { padding: 0 1.75rem; color: rgba(234,242,241,.35); font-family: 'JetBrains Mono', monospace; font-size: .8rem; letter-spacing: .04em; }
        .marquee-track span.dot::before { content: '◆'; color: var(--teal); margin-right: 1.75rem; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ============ REVEAL ON SCROLL ============ */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        /* ============ STAT / BENTO CARDS ============ */
        .stat-card {
            position: relative;
            overflow: hidden;
            transition: transform .35s cubic-bezier(.2,.8,.2,1), border-color .35s ease, box-shadow .35s ease;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            border-color: rgba(20,224,196,.35);
            box-shadow: 0 20px 45px -20px rgba(20,224,196,.25);
        }
        .stat-card::before {
            content: '';
            position: absolute; inset: -1px;
            background: radial-gradient(200px circle at var(--mx,50%) var(--my,0%), rgba(20,224,196,.15), transparent 60%);
            opacity: 0; transition: opacity .3s ease;
            pointer-events: none;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon {
            width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 14px;
        }

        /* ============ MAP SECTION ============ */
        #map { height: 560px !important; min-height: 560px !important; width: 100% !important; max-width: 100% !important; filter: saturate(1.05); }
        .map-panel { transition: box-shadow .3s ease; }
        .info-value { transition: color .35s ease, transform .35s ease; }

        .badge-live {
            position: relative;
            padding-left: 22px;
        }
        .badge-live::before {
            content: '';
            position: absolute; left: 8px; top: 50%;
            width: 7px; height: 7px; margin-top: -3.5px;
            border-radius: 50%; background: var(--teal);
            box-shadow: 0 0 8px 1px var(--teal);
            animation: livePulse 1.8s ease-in-out infinite;
        }
        @keyframes livePulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(20,224,196,.6), 0 0 8px 1px var(--teal); }
            50% { box-shadow: 0 0 0 6px rgba(20,224,196,0), 0 0 8px 1px var(--teal); }
        }

        /* ============ INFO CARDS ============ */
        .info-card { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -18px rgba(20,224,196,.3);
            border-color: rgba(20,224,196,.3);
        }

        ::selection { background: rgba(20,224,196,.3); color: #fff; }

        @media (prefers-reduced-motion: reduce) {
            .blob, .radar-ring, .chip-dot, .cta-btn, .badge-live::before, .marquee-track, .gradient-text { animation: none !important; }
            .reveal { transition: none !important; opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="relative">

    <div class="mesh-bg">
        <div class="blob b1"></div>
        <div class="blob b2"></div>
        <div class="blob b3"></div>
        <div class="noise-grid"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 nav-glass z-50">
        <div class="max-w-7xl mx-auto h-16 flex items-center justify-between px-6">

            <div class="flex items-center gap-4">

                <div class="logo-lockup">
                    <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}"
                         alt="Logo Kabupaten Probolinggo"
                         class="logo-fade-in">
                    <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}"
                         alt="Logo Dinas Kesehatan Kabupaten Probolinggo"
                         class="logo-fade-in d2">
                </div>

                <div class="logo-divider hidden sm:block"></div>

                <div class="flex items-center gap-3">
                    <div class="radar-mark">
                        <div class="radar-ring"></div>
                        <div class="radar-ring"></div>
                        <div class="radar-ring"></div>
                        <div class="radar-core"></div>
                    </div>

                    <span class="font-display font-bold text-xl tracking-tight text-white">
                        SIG PROMETHEE
                    </span>
                </div>

            </div>

            <div class="space-x-8 hidden md:flex font-medium text-sm">

                <a href="#" class="nav-link">
                    Beranda
                </a>

                <a href="#" class="nav-link">
                    Fasilitas Kesehatan
                </a>

                <a href="#" class="nav-link">
                    Hasil PROMETHEE
                </a>

            </div>

            <a href="#map-section" class="hidden md:inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-full glass hover:border-teal/40 transition-colors">
                Buka Peta
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>

        </div>
    </nav>

    <!-- Hero -->
    <section class="relative pt-40 pb-28 px-6">

        <div class="relative max-w-5xl mx-auto text-center">

            <span class="reveal is-visible chip text-xs font-mono-data uppercase tracking-widest mb-7">
                <span class="chip-dot"></span>
                Kabupaten Probolinggo · 24 Kecamatan
            </span>

            <h1 class="reveal is-visible hero-title font-display font-extrabold text-white">

                Sistem Informasi

                <span class="block gradient-text">Geografis Kesehatan</span>

            </h1>

            <p class="reveal is-visible mt-7 text-lg text-white/55 max-w-xl mx-auto" style="transition-delay:.1s">

                Pemetaan wilayah prioritas peningkatan fasilitas kesehatan
                pakai metode PROMETHEE — data real, visual jelas, langsung ke intinya.

            </p>

            <div class="reveal is-visible mt-10 flex flex-wrap items-center justify-center gap-4" style="transition-delay:.2s">
                <a href="#map-section"
                    class="cta-btn inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-void font-semibold">

                    Lihat Peta Sekarang

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>

                </a>

                <a href="#" class="cta-ghost inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white/80 font-medium">
                    Lihat Hasil PROMETHEE
                </a>
            </div>

        </div>

        <!-- Ticker -->
        <div class="reveal is-visible mt-20 marquee-wrap" style="transition-delay:.3s">
            <div class="marquee-track">
                <span class="dot">KRAKSAAN</span><span class="dot">SUKAPURA</span><span class="dot">SUMBER</span><span class="dot">DRINGU</span><span class="dot">PAJARAKAN</span><span class="dot">TONGAS</span><span class="dot">LUMBANG</span><span class="dot">SUKAPURA</span><span class="dot">LEC EGES</span><span class="dot">GADING</span><span class="dot">MARON</span><span class="dot">TIRIS</span>
                <span class="dot">KRAKSAAN</span><span class="dot">SUKAPURA</span><span class="dot">SUMBER</span><span class="dot">DRINGU</span><span class="dot">PAJARAKAN</span><span class="dot">TONGAS</span><span class="dot">LUMBANG</span><span class="dot">SUKAPURA</span><span class="dot">LEC EGES</span><span class="dot">GADING</span><span class="dot">MARON</span><span class="dot">TIRIS</span>
            </div>
        </div>

    </section>

    <section class="relative max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

            <div class="reveal stat-card glass rounded-3xl p-6">
                <div class="stat-icon bg-teal/10 mb-4">
                    <svg class="w-5 h-5 text-teal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <p class="text-white/45 text-sm">
                    Total Kecamatan
                </p>

                <h2 id="totalKecamatan"
                    class="font-mono-data text-3xl font-semibold text-teal mt-1">

                    0

                </h2>

            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.05s">
                <div class="stat-icon bg-teal/10 mb-4">
                    <svg class="w-5 h-5 text-teal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 11h.01M15 11h.01M9 15h.01M15 15h.01"/>
                    </svg>
                </div>
                <p class="text-white/45 text-sm">
                    Total Faskes
                </p>

                <h2 id="totalFaskes"
                    class="font-mono-data text-3xl font-semibold text-teal mt-1">

                    0

                </h2>

            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.1s">
                <div class="stat-icon bg-rose-400/10 mb-4">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12"/>
                        <rect x="4" y="4" width="16" height="16" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="text-white/45 text-sm">
                    Rumah Sakit
                </p>

                <h2 id="rumahSakit"
                    class="font-mono-data text-3xl font-semibold text-rose-400 mt-1">

                    0

                </h2>

            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.15s">
                <div class="stat-icon bg-emerald-400/10 mb-4">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8" />
                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="text-white/45 text-sm">
                    Puskesmas
                </p>

                <h2 id="puskesmas"
                    class="font-mono-data text-3xl font-semibold text-emerald-400 mt-1">

                    0

                </h2>

            </div>

            <div class="reveal stat-card glass rounded-3xl p-6" style="transition-delay:.2s">
                <div class="stat-icon bg-amber/10 mb-4">
                    <svg class="w-5 h-5 text-amber" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 3v4M17 5h4M3 12l1.5-4.5L9 6l-4.5-1.5L3 0M3 21l7-4 7 4V10l-7-4-7 4v11z"/>
                    </svg>
                </div>
                <p class="text-white/45 text-sm">
                    Klinik
                </p>

                <h2 id="klinik"
                    class="font-mono-data text-3xl font-semibold text-amber mt-1">

                    0

                </h2>

            </div>

        </div>

    </section>

    <!-- MAP -->
    <section id="map-section" class="relative py-24 px-6">

        <div class="max-w-7xl mx-auto">

            <div class="reveal text-center mb-10">
                <span class="chip text-xs font-mono-data uppercase tracking-widest mb-4"><span class="chip-dot"></span>Peta Interaktif</span>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-white mt-5">Peta Sebaran &amp; Prioritas Wilayah</h2>
                <p class="text-white/45 mt-2 max-w-xl mx-auto">Klik kecamatan pada peta untuk melihat detail data fasilitas kesehatan.</p>
            </div>

            <div class="reveal map-panel glass rounded-3xl overflow-hidden">

                <div class="border-b border-white/10 px-6 py-4 flex justify-between items-center">

                    <h2 class="font-display font-semibold text-lg text-white">

                        Persebaran Fasilitas Kesehatan

                    </h2>

                    <span class="badge-live px-3 py-1 rounded-full bg-teal/10 text-teal text-sm font-medium">

                        Live Data

                    </span>

                </div>

                <div class="grid lg:grid-cols-4">

                    <!-- ====================== -->
                    <!-- MAP -->
                    <!-- ====================== -->

                    <div class="lg:col-span-3 relative">

                        <div id="map"></div>

                        <div id="loadingMap"
                            class="absolute inset-0 bg-void/85 backdrop-blur-sm flex items-center justify-center z-50">

                            <div class="text-center">

                                <svg
                                    class="animate-spin h-10 w-10 mx-auto text-teal"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24">

                                    <circle
                                        class="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-width="4"/>

                                    <path
                                        class="opacity-75"
                                        fill="currentColor"
                                        d="M4 12a8 8 0 018-8v8z"/>

                                </svg>

                                <p class="mt-3 text-white/60 font-medium">

                                    Memuat data peta...

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- ====================== -->
                    <!-- SIDEBAR -->
                    <!-- ====================== -->

                    <div class="border-l border-white/10 p-6">

                        <h2 class="font-display text-xl font-bold mb-6 text-white">

                            Informasi Kecamatan

                        </h2>

                        <div class="space-y-5">

                            <div>

                                <label class="text-xs uppercase tracking-wide text-white/35 font-mono-data">

                                    Nama Kecamatan

                                </label>

                                <p id="infoNama"
                                class="info-value font-semibold text-lg text-white">

                                    Klik salah satu kecamatan

                                </p>

                            </div>

                            <div>

                                <label class="text-xs uppercase tracking-wide text-white/35 font-mono-data">

                                    Jumlah Penduduk

                                </label>

                                <p id="infoPenduduk"
                                class="info-value font-semibold font-mono-data text-white/85">

                                    -

                                </p>

                            </div>

                            <div>

                                <label class="text-xs uppercase tracking-wide text-white/35 font-mono-data">

                                    Kepadatan Penduduk

                                </label>

                                <p id="infoKepadatan"
                                class="info-value font-semibold font-mono-data text-white/85">

                                    -

                                </p>

                            </div>

                            <div>

                                <label class="text-xs uppercase tracking-wide text-white/35 font-mono-data">

                                    Jumlah Fasilitas Kesehatan

                                </label>

                                <p id="infoFaskes"
                                class="info-value font-semibold font-mono-data text-white/85">

                                    -

                                </p>

                            </div>

                            <div>

                                <label class="text-xs uppercase tracking-wide text-white/35 font-mono-data">

                                    Jumlah Tenaga Medis

                                </label>

                                <p id="infoTenaga"
                                class="info-value font-semibold font-mono-data text-white/85">

                                    -

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Informasi -->
    <section class="relative max-w-7xl mx-auto px-6 pb-24">

        <div class="grid md:grid-cols-4 gap-5">

            <div class="reveal info-card glass rounded-2xl p-5">

                <h3 class="font-display font-semibold text-rose-400 flex items-center gap-2">
                    <span class="text-lg">🏥</span> Rumah Sakit
                </h3>

                <p class="text-sm text-white/45 mt-2">
                    Seluruh rumah sakit di Kabupaten Probolinggo.
                </p>

            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.05s">

                <h3 class="font-display font-semibold text-emerald-400 flex items-center gap-2">
                    <span class="text-lg">🟢</span> Puskesmas
                </h3>

                <p class="text-sm text-white/45 mt-2">
                    Seluruh puskesmas aktif.
                </p>

            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.1s">

                <h3 class="font-display font-semibold text-teal flex items-center gap-2">
                    <span class="text-lg">🔵</span> Klinik
                </h3>

                <p class="text-sm text-white/45 mt-2">
                    Klinik pratama dan utama.
                </p>

            </div>

            <div class="reveal info-card glass rounded-2xl p-5" style="transition-delay:.15s">

                <h3 class="font-display font-semibold text-white flex items-center gap-2">
                    <span class="text-lg">📍</span> Kecamatan
                </h3>

                <p class="text-sm text-white/45 mt-2">
                    Wilayah administrasi Kabupaten Probolinggo.
                </p>

            </div>

        </div>

    </section>

    <footer class="relative border-t border-white/10">

        <div class="max-w-7xl mx-auto py-6 px-6 flex flex-wrap justify-between items-center gap-4">

            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}"
                     alt="Logo Kabupaten Probolinggo"
                     class="h-8 w-auto opacity-70 hover:opacity-100 transition-opacity">
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}"
                     alt="Logo Dinas Kesehatan Kabupaten Probolinggo"
                     class="h-8 w-auto opacity-70 hover:opacity-100 transition-opacity">
                <span class="text-sm text-white/35">
                    © 2026 Politeknik Negeri Jember
                </span>
            </div>

            <span class="text-sm text-white/35 font-mono-data">

                Sistem Informasi Geografis PROMETHEE

            </span>

        </div>

    </footer>

    <script>
        // Scroll-reveal + cursor-glow spotlight pada stat-card.
        // Tidak menyentuh #map, #loadingMap, atau elemen data (#totalKecamatan, dsb)
        // sehingga logika app.js yang sudah ada tetap berjalan seperti biasa.
        document.addEventListener('DOMContentLoaded', function () {
            var revealEls = document.querySelectorAll('.reveal:not(.is-visible)');
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.15 });
                revealEls.forEach(function (el) { observer.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            }

            document.querySelectorAll('.stat-card').forEach(function (card) {
                card.addEventListener('mousemove', function (e) {
                    var rect = card.getBoundingClientRect();
                    card.style.setProperty('--mx', ((e.clientX - rect.left) / rect.width * 100) + '%');
                    card.style.setProperty('--my', ((e.clientY - rect.top) / rect.height * 100) + '%');
                });
            });

            var mapEl = document.getElementById('map');

            // Paksa ukuran #map langsung lewat inline style JS -- ini prioritas
            // paling tinggi di CSS cascade (di atas semua <style>/<link> manapun,
            // termasuk yang disuntik belakangan oleh Vite dev client), jadi
            // dijamin menang apapun urutan loading CSS-nya.
            function forceMapSize() {
                if (!mapEl) return;
                mapEl.style.setProperty('height', '560px', 'important');
                mapEl.style.setProperty('width', '100%', 'important');
            }
            forceMapSize();

            function nudgeMapResize() {
                forceMapSize();
                window.dispatchEvent(new Event('resize'));
            }
            window.addEventListener('load', function () {
                setTimeout(nudgeMapResize, 150);
                setTimeout(nudgeMapResize, 500);
                setTimeout(nudgeMapResize, 1200);
            });

            if (mapEl && 'ResizeObserver' in window) {
                var lastW = 0, lastH = 0;
                var ro = new ResizeObserver(function (entries) {
                    var box = entries[0].contentRect;
                    if (Math.abs(box.width - lastW) > 2 || Math.abs(box.height - lastH) > 2) {
                        lastW = box.width; lastH = box.height;
                        nudgeMapResize();
                    }
                });
                ro.observe(mapEl);
            }
        });
    </script>

</body>
</html>