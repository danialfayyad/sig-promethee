<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIG Fasilitas Kesehatan - Kabupaten Probolinggo')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind dikompilasi lewat Vite (tailwind.config.js sudah berisi
         warna mint/paper/ink/teal/coral/amber/leaf/sky). Jangan tambahkan
         script CDN Tailwind lagi di sini — itu penyebab styling bentrok
         yang kemarin bikin tampilan berantakan. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --mint: #F3F9F7;
            --paper: #FFFFFF;
            --ink: #0F2C2C;
            --ink-soft: #3F5F5B;
            --teal: #0D8C7E;
            --teal-dark: #076358;
            --teal-light: #CFEAE5;
            --coral: #E8604A;
            --amber: #E8A23D;
            --leaf: #2FAE66;
            --sky: #4E8FD1;
            --line: #E1EEEB;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--mint);
            color: var(--ink);
            overflow-x: hidden;
        }

        h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }

        /* ============ GLOBAL MESH BACKGROUND ============ */
        .mesh-bg { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .blob { position: absolute; border-radius: 50%; filter: blur(110px); opacity: .35; animation: floatBlob 20s ease-in-out infinite; }
        .blob.b1 { width: 460px; height: 460px; top: -140px; left: -100px; background: var(--teal-light); animation-duration: 22s; }
        .blob.b2 { width: 420px; height: 420px; top: 25%; right: -160px; background: #DCEAF6; animation-duration: 26s; animation-delay: -6s; }
        .blob.b3 { width: 380px; height: 380px; bottom: -160px; left: 22%; background: var(--amber); opacity: .16; animation-duration: 28s; animation-delay: -12s; }
        @keyframes floatBlob {
            0%, 100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(40px, -30px) scale(1.08); }
            66% { transform: translate(-30px, 25px) scale(0.95); }
        }
        .noise-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(15,44,44,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(15,44,44,.045) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 15%, black 40%, transparent 100%);
        }

        .glass {
            background: rgba(255,255,255,.86);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--line);
            box-shadow: 0 20px 50px -32px rgba(15,44,44,.28);
        }

        /* ============ NAVBAR (dipakai partials/navbar.blade.php) ============ */
        .nav-glass {
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--line);
        }
        .nav-link { position: relative; color: rgba(15,44,44,.62); transition: color .25s ease; }
        .nav-link::after {
            content: ''; position: absolute; left: 0; bottom: -4px; width: 0%; height: 2px; border-radius: 2px;
            background: linear-gradient(90deg, var(--teal), var(--coral));
            transition: width .25s ease;
        }
        .nav-link:hover { color: var(--teal-dark); }
        .nav-link:hover::after { width: 100%; }
        .nav-link.active { color: var(--teal-dark); font-weight: 600; }
        .nav-link.active::after { width: 100%; }

        .logo-lockup { display: flex; align-items: center; gap: 12px; }
        .logo-lockup img { height: 38px; width: auto; transition: filter .3s ease, transform .3s ease; }
        .logo-lockup img:hover { transform: translateY(-1px) scale(1.04); filter: drop-shadow(0 4px 10px rgba(13,140,126,.25)); }
        .logo-divider { width: 1px; height: 28px; background: var(--line); }
        .logo-fade-in { animation: logoFadeIn .8s cubic-bezier(.2,.8,.2,1) both; }
        .logo-fade-in.d2 { animation-delay: .12s; }
        @keyframes logoFadeIn {
            from { opacity: 0; transform: translateY(-6px) scale(.92); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .radar-mark { position: relative; width: 36px; height: 36px; flex-shrink: 0; }
        .radar-ring { position: absolute; inset: 0; border: 1.5px solid var(--teal); border-radius: 50%; opacity: 0; animation: radarSweep 2.4s ease-out infinite; }
        .radar-ring:nth-child(2) { animation-delay: .6s; }
        .radar-ring:nth-child(3) { animation-delay: 1.2s; }
        @keyframes radarSweep { 0% { transform: scale(0.3); opacity: .8; } 100% { transform: scale(1.25); opacity: 0; } }
        .radar-core { position: absolute; inset: 0; margin: auto; width: 10px; height: 10px; border-radius: 50%; background: var(--coral); box-shadow: 0 0 12px 2px rgba(232,96,74,.55); }

        /* ============ CHIP / BADGE ============ */
        .chip {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px;
            background: rgba(13,140,126,.08); border: 1px solid rgba(13,140,126,.28); color: var(--teal-dark);
            font-size: .72rem; letter-spacing: .08em; text-transform: uppercase; font-family: 'JetBrains Mono', monospace;
        }
        .chip-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); box-shadow: 0 0 8px 1px rgba(13,140,126,.6); animation: blink 1.6s ease-in-out infinite; }
        @keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: .3; } }

        .badge-live { position: relative; padding-left: 22px; }
        .badge-live::before {
            content: ''; position: absolute; left: 8px; top: 50%; width: 7px; height: 7px; margin-top: -3.5px;
            border-radius: 50%; background: var(--teal); box-shadow: 0 0 8px 1px rgba(13,140,126,.6);
            animation: livePulse 1.8s ease-in-out infinite;
        }
        @keyframes livePulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(13,140,126,.35), 0 0 8px 1px rgba(13,140,126,.6); }
            50% { box-shadow: 0 0 0 6px rgba(13,140,126,0), 0 0 8px 1px rgba(13,140,126,.6); }
        }

        /* ============ CTA ============ */
        .cta-btn {
            position: relative; color: #fff;
            background: linear-gradient(90deg, var(--teal), var(--sky), var(--coral), var(--teal));
            background-size: 300% 100%; animation: gradientShift 6s ease infinite;
            box-shadow: 0 10px 30px -12px rgba(13,140,126,.4);
            transition: box-shadow .3s ease, transform .2s ease;
        }
        .cta-btn:hover { box-shadow: 0 14px 38px -8px rgba(13,140,126,.5); transform: translateY(-2px); }
        @keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .cta-ghost { border: 1px solid var(--line); background: var(--paper); transition: border-color .25s ease, background .25s ease; }
        .cta-ghost:hover { border-color: rgba(13,140,126,.45); background: rgba(13,140,126,.06); }

        /* ============ REVEAL ON SCROLL ============ */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        /* ============ STAT CARDS ============ */
        .stat-card { position: relative; overflow: hidden; transition: transform .35s cubic-bezier(.2,.8,.2,1), border-color .35s ease, box-shadow .35s ease; }
        .stat-card:hover { transform: translateY(-6px); border-color: rgba(13,140,126,.35); box-shadow: 0 22px 45px -24px rgba(13,140,126,.35); }
        .stat-card::before {
            content: ''; position: absolute; inset: -1px;
            background: radial-gradient(200px circle at var(--mx,50%) var(--my,0%), rgba(13,140,126,.12), transparent 60%);
            opacity: 0; transition: opacity .3s ease; pointer-events: none;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon { width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 13px; }

        /* ============ MAP PANEL ============ */
        #map { height: 560px !important; min-height: 560px !important; width: 100% !important; max-width: 100% !important; position: relative; z-index: 1; }
        .map-panel { transition: box-shadow .3s ease; }
        #loadingMap {
            position: absolute; inset: 0;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            z-index: 50;
        }

        /* ============ INFO ROWS / CARDS ============ */
        .info-value { transition: color .35s ease, transform .35s ease; }
        .info-row { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; padding: .65rem 0; border-bottom: 1px solid var(--line); }
        .info-row:last-child { border-bottom: none; }
        .info-key { font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; color: var(--ink-soft); font-family: 'JetBrains Mono', monospace; white-space: nowrap; }
        .info-val { font-weight: 600; color: var(--ink); text-align: right; transition: color .3s ease; }

        .panel-card, .info-card { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
        .panel-card:hover, .info-card:hover { transform: translateY(-4px); box-shadow: 0 18px 34px -20px rgba(13,140,126,.35); border-color: rgba(13,140,126,.3); }

        /* ============ MARQUEE TICKER (dipakai landing) ============ */
        .marquee-wrap { overflow: hidden; white-space: nowrap; -webkit-mask-image: linear-gradient(90deg, transparent, black 8%, black 92%, transparent); mask-image: linear-gradient(90deg, transparent, black 8%, black 92%, transparent); }
        .marquee-track { display: inline-flex; animation: marquee 32s linear infinite; }
        .marquee-track span { padding: 0 1.75rem; color: rgba(15,44,44,.34); font-family: 'JetBrains Mono', monospace; font-size: .8rem; letter-spacing: .04em; }
        .marquee-track span.dot::before { content: '◆'; color: var(--teal); margin-right: 1.75rem; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ============ HERO (dipakai landing) ============ */
        .hero-title { font-size: clamp(2.6rem, 6vw, 5rem); line-height: 1.02; letter-spacing: -.02em; }
        .gradient-text {
            background: linear-gradient(100deg, var(--teal) 0%, var(--coral) 55%, var(--amber) 100%);
            background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: shineText 5s linear infinite;
        }
        @keyframes shineText { to { background-position: 200% center; } }

        .hero-visual { position: absolute; inset: 0; pointer-events: none; z-index: 0; }
        .hero-route { position: absolute; top: 8%; left: 0; width: 100%; height: 220px; opacity: .55; }
        .floating-badge { position: absolute; width: 58px; height: 58px; }
        .fb-ping { position: absolute; inset: -7px; border-radius: 20px; opacity: .35; animation: pingScale 2.8s ease-out infinite; }
        .fb-core { position: relative; z-index: 2; width: 100%; height: 100%; border-radius: 16px; color: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 14px 28px -10px rgba(15,44,44,.3); animation: floatY 5.5s ease-in-out infinite; }
        .fb-1 { top: 6%; left: 6%; } .fb-1 .fb-core, .fb-1 .fb-ping { background: var(--coral); }
        .fb-2 { top: 12%; right: 7%; } .fb-2 .fb-core, .fb-2 .fb-ping { background: var(--leaf); } .fb-2 .fb-core { animation-delay: -1.6s; } .fb-2 .fb-ping { animation-delay: -1s; }
        .fb-3 { bottom: 10%; left: 12%; } .fb-3 .fb-core, .fb-3 .fb-ping { background: var(--amber); } .fb-3 .fb-core { animation-delay: -3.2s; } .fb-3 .fb-ping { animation-delay: -2s; }
        .fb-4 { bottom: 16%; right: 13%; } .fb-4 .fb-core, .fb-4 .fb-ping { background: var(--teal-dark); } .fb-4 .fb-core { animation-delay: -0.8s; } .fb-4 .fb-ping { animation-delay: -1.6s; }
        @keyframes floatY { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-16px) rotate(2deg); } }
        @keyframes pingScale { 0% { transform: scale(.7); opacity: .45; } 100% { transform: scale(1.5); opacity: 0; } }

        ::selection { background: rgba(13,140,126,.25); color: var(--ink); }

        @media (prefers-reduced-motion: reduce) {
            .blob, .radar-ring, .chip-dot, .cta-btn, .badge-live::before, .marquee-track, .gradient-text,
            .fb-core, .fb-ping { animation: none !important; }
            .hero-route { display: none !important; }
            .reveal { transition: none !important; opacity: 1 !important; transform: none !important; }
        }

        /* Bottom nav safe area */
        .safe-pb { padding-bottom: env(safe-area-inset-bottom, 0); }
        @media (max-width: 767px) {
            body { padding-bottom: 64px; }
        }
    </style>

    @stack('styles')
</head>
<body class="relative">

    <div class="mesh-bg">
        <div class="blob b1"></div>
        <div class="blob b2"></div>
        <div class="blob b3"></div>
        <div class="noise-grid"></div>
    </div>

    @include('partials.navbar')

    <main class="relative z-10">
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.bottom-nav')

    <script>
        // Reveal-on-scroll + cursor-glow spotlight pada stat-card.
        // Dipakai bersama oleh landing page & dashboard.
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile nav toggle
            var toggle = document.getElementById('mobileNavToggle');
            var panel = document.getElementById('mobileNavPanel');
            var iconMenu = document.getElementById('iconMenu');
            var iconClose = document.getElementById('iconClose');
            if (toggle && panel) {
                toggle.addEventListener('click', function () {
                    var open = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !open);
                    if (iconMenu) iconMenu.classList.toggle('hidden', open);
                    if (iconClose) iconClose.classList.toggle('hidden', !open);
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
                panel.querySelectorAll('a').forEach(function (a) {
                    a.addEventListener('click', function () {
                        panel.classList.add('hidden');
                        if (iconMenu) iconMenu.classList.remove('hidden');
                        if (iconClose) iconClose.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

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

            // Fix ukuran #map — dipakai di landing & dashboard, keduanya punya id="map".
            var mapEl = document.getElementById('map');
            if (mapEl) {
                function forceMapSize() {
                    mapEl.style.setProperty('height', mapEl.dataset.mapHeight || '560px', 'important');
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

                if ('ResizeObserver' in window) {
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
            }
        });
    </script>

    @stack('scripts')
</body>
</html>