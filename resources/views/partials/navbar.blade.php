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

            <a href="#map-section" class="nav-link">
                Fasilitas Kesehatan
            </a>

            <a href="{{ route('kecamatan.ranking') }}" class="nav-link">
                Hasil PROMETHEE
            </a>

        </div>

        <a href="#map-section" class="hidden md:inline-flex items-center gap-1.5 text-sm font-medium px-4 py-2 rounded-full glass text-ink-soft hover:border-teal/40 transition-colors">
            Buka Peta
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>

    </div>
</nav>

<div class="h-16"></div>