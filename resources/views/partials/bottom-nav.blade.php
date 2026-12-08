<nav class="fixed bottom-0 left-0 right-0 z-40 md:hidden bg-paper/95 backdrop-blur-md border-t border-line safe-pb" aria-label="Navigasi bawah">
    <div class="grid grid-cols-3 gap-1 px-2 py-1">
        <a href="{{ route('home') }}"
           @if(request()->routeIs('home')) aria-current="page" @endif
           class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] px-2 py-1.5 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('home') ? 'text-teal-dark bg-teal-light/40 font-semibold' : 'text-ink-soft hover:bg-mint' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <span>Peta</span>
        </a>

        <a href="{{ route('kecamatan.ranking') }}"
           @if(request()->routeIs('kecamatan.ranking', 'kecamatan.show')) aria-current="page" @endif
           class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] px-2 py-1.5 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('kecamatan.ranking', 'kecamatan.show') ? 'text-teal-dark bg-teal-light/40 font-semibold' : 'text-ink-soft hover:bg-mint' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M7 6h10M7 18h10"/>
            </svg>
            <span>Peringkat</span>
        </a>

        @auth
            <a href="{{ route('admin.dashboard') }}"
               class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] px-2 py-1.5 rounded-lg text-xs font-medium text-ink-soft hover:bg-mint transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Admin</span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] px-2 py-1.5 rounded-lg text-xs font-medium text-ink-soft hover:bg-mint transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Masuk</span>
            </a>
        @endauth
    </div>
</nav>
