<header class="bg-paper h-16 flex justify-between items-center px-4 sm:px-6 border-b border-line sticky top-0 z-30 gap-3">

    <div class="flex items-center gap-3">
        <button id="adminSidebarOpen"
                type="button"
                aria-label="Buka menu navigasi"
                aria-controls="adminSidebar"
                aria-expanded="false"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-line bg-paper text-ink hover:bg-mint">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <p class="text-xs text-ink-soft font-mono-data uppercase tracking-wide">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    <div class="flex items-center gap-3 sm:gap-4">
        <div class="hidden sm:flex items-center gap-3 pr-4 border-r border-line">
            <div class="leading-tight text-right">
                <p class="text-sm font-semibold text-ink">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-xs text-ink-soft">Administrator</p>
            </div>
            <div class="w-9 h-9 rounded-full bg-teal-dark flex items-center justify-center text-white text-sm font-bold font-display" aria-hidden="true">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 min-h-[40px] text-[#C43B27] hover:bg-red-50 px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>

</header>
