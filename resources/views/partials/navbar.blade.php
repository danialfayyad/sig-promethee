<header class="fixed top-0 left-0 right-0 nav-glass z-40">
    <nav class="max-w-7xl mx-auto h-16 flex items-center justify-between px-4 sm:px-6 gap-4" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}"
                 alt="Lambang Kabupaten Probolinggo"
                 width="34"
                 height="34"
                 class="h-8 w-auto shrink-0">
            <div class="min-w-0">
                <span class="block font-display font-bold text-base sm:text-lg tracking-tight text-ink truncate">
                    Peta Layanan Kesehatan
                </span>
                <span class="block text-[11px] text-ink-soft truncate">
                    Kabupaten Probolinggo
                </span>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('home') }}"
               @if(request()->routeIs('home')) aria-current="page" @endif
               class="py-2 transition-colors {{ request()->routeIs('home') ? 'text-teal-dark font-semibold border-b-2 border-teal-dark' : 'text-ink-soft hover:text-teal-dark' }}">
                Peta Sebaran
            </a>

            <a href="{{ route('kecamatan.ranking') }}"
               @if(request()->routeIs('kecamatan.ranking', 'kecamatan.show')) aria-current="page" @endif
               class="py-2 transition-colors {{ request()->routeIs('kecamatan.ranking', 'kecamatan.show') ? 'text-teal-dark font-semibold border-b-2 border-teal-dark' : 'text-ink-soft hover:text-teal-dark' }}">
                Peringkat Kecamatan
            </a>
        </div>

        <div class="hidden md:flex items-center gap-3">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg bg-teal-dark hover:bg-teal text-white text-sm font-semibold transition-colors">
                    Panel Admin
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg border border-line bg-paper text-ink hover:bg-teal-light/40 text-sm font-medium transition-colors">
                    Masuk Petugas
                </a>
            @endauth
        </div>

        <div class="md:hidden shrink-0">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 rounded-lg bg-teal-dark text-white text-xs font-semibold">
                    Admin
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 rounded-lg border border-line bg-paper text-ink text-xs font-semibold">
                    Masuk
                </a>
            @endauth
        </div>
    </nav>
</header>

<div class="h-16" aria-hidden="true"></div>
