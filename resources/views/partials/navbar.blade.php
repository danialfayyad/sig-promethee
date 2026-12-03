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

                <span class="font-display font-bold text-xl tracking-tight text-ink">
                    SIG PROMETHEE
                </span>
            </div>

        </div>

        <div class="space-x-8 hidden md:flex font-medium text-sm">

            <a href="{{ route('home') }}"
               class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ route('dashboard.user') }}"
               class="nav-link {{ request()->routeIs('dashboard.user') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('home') }}#map-section" class="nav-link">
                Fasilitas Kesehatan
            </a>

            <a href="{{ route('kecamatan.ranking') }}" class="nav-link {{ request()->routeIs('kecamatan.ranking') ? 'active' : '' }}">
                Hasil PROMETHEE
            </a>

        </div>

        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('home') }}#map-section" class="inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-full glass text-ink-soft hover:border-teal/40 transition-colors">
                Buka Peta
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold px-4 py-2 rounded-full bg-[var(--teal)] text-white hover:bg-[var(--teal-dark)] transition-colors">Admin</a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-full border border-[var(--line)] bg-white text-ink hover:bg-slate-50 transition-colors">Masuk</a>
            @endauth
        </div>

        {{-- Hamburger mobile --}}
        <button id="mobileNavToggle" type="button" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[var(--line)] bg-white text-ink hover:bg-slate-50 transition-colors" aria-expanded="false" aria-controls="mobileNavPanel" aria-label="Buka menu">
            <svg id="iconMenu" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg id="iconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

    </div>

    {{-- Mobile panel --}}
    <div id="mobileNavPanel" class="hidden md:hidden border-t border-[var(--line)] bg-white/95 backdrop-blur-md">
        <div class="px-6 py-4 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-[var(--teal)]/10 text-[var(--teal)]' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Beranda
            </a>
            <a href="{{ route('dashboard.user') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('dashboard.user') ? 'bg-[var(--teal)]/10 text-[var(--teal)]' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('home') }}#map-section" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="2.5"/></svg>
                Peta Faskes
            </a>
            <a href="{{ route('kecamatan.ranking') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('kecamatan.ranking') ? 'bg-[var(--teal)]/10 text-[var(--teal)]' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>
                Hasil PROMETHEE
            </a>
            <div class="pt-3 mt-3 border-t border-[var(--line)] flex gap-2">
                <a href="{{ route('home') }}#map-section" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[var(--teal)] text-white text-sm font-semibold">Buka Peta</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[var(--line)] bg-white text-sm font-medium">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[var(--line)] bg-white text-sm font-medium">Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="h-16"></div>