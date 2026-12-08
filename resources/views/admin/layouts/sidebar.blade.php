<div id="adminSidebarBackdrop" class="hidden fixed inset-0 bg-ink/40 z-40 lg:hidden" aria-hidden="true"></div>

<aside id="adminSidebar"
       class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen bg-paper border-r border-line flex-shrink-0 flex flex-col transition-transform duration-200">

    <div class="p-5 border-b border-line flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}"
                 alt="Lambang Kabupaten Probolinggo"
                 width="32"
                 height="32"
                 class="h-8 w-auto shrink-0">
            <div class="min-w-0">
                <p class="font-display text-sm font-bold text-ink leading-tight truncate">
                    SIG PROMETHEE
                </p>
                <p class="text-ink-soft text-[11px] font-mono-data uppercase tracking-wider mt-0.5">
                    Panel Admin
                </p>
            </div>
        </div>

        <button id="adminSidebarClose"
                type="button"
                aria-label="Tutup menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-ink-soft hover:bg-mint">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="p-4 space-y-1 flex-1 overflow-y-auto" aria-label="Navigasi admin">
        @php
            $links = [
                ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'admin.kecamatan.index', 'label' => 'Kecamatan', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                ['route' => 'admin.faskes.index', 'label' => 'Fasilitas Kesehatan', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21h2m0 0h10M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 6v-3a1 1 0 011-1h0a1 1 0 011 1v3'],
                ['route' => 'admin.kriteria.index', 'label' => 'Kriteria & Akses', 'icon' => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7'],
                ['route' => 'admin.promethee.index', 'label' => 'PROMETHEE II', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ];
            $current = Route::currentRouteName();
        @endphp

        @foreach ($links as $link)
            @php
                $active = $current === $link['route'] || str_starts_with((string) $current, str_replace('.index', '.', $link['route']));
            @endphp
            <a href="{{ route($link['route']) }}"
               @if($active) aria-current="page" @endif
               class="group flex items-center gap-3 min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                   {{ $active ? 'bg-teal-light/50 text-teal-dark font-semibold' : 'text-ink-soft hover:bg-mint hover:text-ink' }}">
                <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-teal-dark' : 'text-ink-soft group-hover:text-ink' }}"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/>
                </svg>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-line">
        <a href="{{ route('home') }}"
           class="flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-lg border border-line bg-mint hover:bg-teal-light/40 text-xs font-semibold text-teal-dark transition-colors">
            Lihat Peta Publik
        </a>
    </div>
</aside>
