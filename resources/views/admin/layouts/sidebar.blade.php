<aside class="w-64 h-screen sticky top-0 bg-white border-r border-[var(--line)] flex-shrink-0 flex flex-col overflow-hidden">

    <div class="p-5 border-b border-[var(--line)] flex items-center gap-3">
        <div class="relative w-9 h-9 flex-shrink-0" aria-hidden="true">
            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-[var(--teal-light)] via-[var(--violet)] to-[var(--amber)]"></div>
            <div class="absolute inset-[2px] rounded-[10px] bg-white flex items-center justify-center">
                <span class="w-2.5 h-2.5 rounded-full bg-[var(--teal)]"></span>
            </div>
        </div>
        <div>
            <h1 class="font-display text-base font-bold text-[var(--ink)] leading-tight">
                SIG PROMETHEE
            </h1>
            <p class="text-slate-400 text-[11px] font-mono-data uppercase tracking-wider mt-0.5">
                Administrator
            </p>
        </div>
    </div>

    <nav class="p-4 space-y-1 flex-1 overflow-hidden" aria-label="Navigasi utama admin">
        @php
            $links = [
                ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'admin.kecamatan.index', 'label' => 'Kecamatan', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                ['route' => 'admin.faskes.index', 'label' => 'Fasilitas Kesehatan', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21h2m0 0h10M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 6v-3a1 1 0 011-1h0a1 1 0 011 1v3'],
                ['route' => 'admin.kriteria.index', 'label' => 'Kriteria', 'icon' => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2'],
                ['route' => null, 'label' => 'Aksesibilitas', 'icon' => 'M12 4a2 2 0 100 4 2 2 0 000-4zM6 10h3l-1 9m4-9h2m0 0l1 9m-1-9V7a3 3 0 013-3'],
                ['route' => 'admin.promethee.index', 'label' => 'PROMETHEE', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['route' => null, 'label' => 'Laporan', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ];
            $current = Route::currentRouteName();
        @endphp

        @foreach ($links as $link)
            @php
                $href = $link['route'] ? route($link['route']) : '#';
                $active = $link['route'] && $current === $link['route'];
                $disabled = is_null($link['route']);
            @endphp
            <a href="{{ $href }}"
                @if ($active) aria-current="page" @endif
                @if ($disabled) aria-disabled="true" tabindex="-1" @endif
                class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                    focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--teal)] focus-visible:ring-offset-2
                    {{ $active
                        ? 'bg-[var(--teal)]/10 text-[var(--teal)]'
                        : ($disabled
                            ? 'text-slate-300 cursor-not-allowed'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--ink)]') }}">

                <svg class="w-5 h-5 transition-colors {{ $active ? 'text-[var(--teal)]' : 'text-slate-400 group-hover:text-[var(--ink)]' }}"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/>
                </svg>

                {{ $link['label'] }}

                @if ($active)
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[var(--teal)] shadow-sm shadow-[var(--teal)]" aria-hidden="true"></span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>