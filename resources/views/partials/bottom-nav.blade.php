{{-- Bottom navbar — tampil hanya di mobile (hidden md) --}}
<nav class="fixed bottom-0 left-0 right-0 z-40 md:hidden bg-white/95 backdrop-blur-md border-t border-[var(--line)] safe-pb" aria-label="Navigasi bawah">
    <div class="flex items-center justify-around px-2 py-1">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('home') ? 'text-[var(--teal)]' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Beranda
        </a>
        <a href="{{ route('home') }}#map-section" class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl text-xs font-medium text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="2.5"/></svg>
            Peta
        </a>
        <a href="{{ route('kecamatan.ranking') }}" class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('kecamatan.ranking') ? 'text-[var(--teal)]' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Peringkat
        </a>
        @auth
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl text-xs font-medium text-slate-400">
                <span class="w-5 h-5 rounded-full bg-[var(--teal)] text-white flex items-center justify-center text-[10px] font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                Admin
            </a>
        @else
            <a href="{{ route('login') }}" class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl text-xs font-medium text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Masuk
            </a>
        @endauth
    </div>
</nav>
