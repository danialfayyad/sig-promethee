<header class="bg-white h-16 flex justify-between items-center px-6 md:px-8 border-b border-[var(--line)] sticky top-0 z-30">

    <div>
        <h2 class="font-display font-bold text-lg text-[var(--ink)]">
            Dashboard Administrator
        </h2>
        <p class="text-xs text-slate-400 font-mono-data hidden sm:block">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    <div class="flex items-center gap-4">

        <div class="hidden sm:flex items-center gap-2 pr-4 border-r border-[var(--line)]">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[var(--teal-light)] via-[var(--violet)] to-[var(--amber)] flex items-center justify-center text-white text-sm font-semibold font-display">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="leading-tight">
                <p class="text-sm font-medium text-[var(--ink)]">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-xs text-slate-400">Admin</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                class="inline-flex items-center gap-2 bg-rose-50 hover:bg-rose-100 text-rose-600 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>

    </div>

</header>