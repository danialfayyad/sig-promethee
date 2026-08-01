<header class="bg-white/80 backdrop-blur-md h-16 flex justify-between items-center px-6 border-b border-[var(--line)] sticky top-0 z-30">

    <div>
        <h2 class="font-display font-semibold text-base text-[var(--ink)] sm:hidden">
            Dashboard
        </h2>
        <p class="text-[11px] text-slate-400 font-mono-data hidden sm:block uppercase tracking-wide">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    <div class="flex items-center gap-4">
        <div class="hidden sm:flex items-center gap-3 pr-4 border-r border-[var(--line)]">
            <div class="leading-tight text-right">
                <p class="text-sm font-semibold text-[var(--ink)]">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-xs text-slate-400">Admin Utama</p>
            </div>
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[var(--teal-light)] via-[var(--violet)] to-[var(--amber)] flex items-center justify-center text-white text-sm font-bold font-display shadow-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="inline-flex items-center gap-1.5 text-rose-500 hover:text-rose-600 hover:bg-rose-50 px-3 py-1.5 rounded-lg text-sm font-medium transition-all duration-200">
                <svg class="w-4.5 h-4.5" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
    </div>

</header>