<footer class="relative border-t border-ink/10 bg-paper/60">

    <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-4 gap-8">

        <div class="md:col-span-2">
            <div class="flex items-center gap-3 mb-4">
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}"
                     alt="Logo Dinas Kesehatan Kabupaten Probolinggo"
                     class="h-10 w-auto">
                <div>
                    <p class="font-display font-semibold text-ink">Dinas Kesehatan</p>
                    <p class="text-sm text-ink/55">Kabupaten Probolinggo</p>
                </div>
            </div>
            <p class="text-sm text-ink/55 max-w-sm leading-relaxed">
                Jl. Panglima Sudirman No. 403, Kraksaan, Kabupaten Probolinggo, Jawa Timur 67282
            </p>
            <div class="flex flex-col gap-1.5 mt-4 text-sm text-ink/55">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-dark shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    dinkes@probolinggokab.go.id
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-dark shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    (0335) 841117
                </span>
            </div>
        </div>

        <div>
            <p class="font-display font-semibold text-ink mb-3 text-sm uppercase tracking-wide">Navigasi</p>
            <div class="flex flex-col gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-ink/55 hover:text-teal-dark transition-colors">Beranda</a>
                <a href="{{ route('dashboard.user') }}" class="text-ink/55 hover:text-teal-dark transition-colors">Dashboard</a>
                <a href="{{ route('home') }}#map-section" class="text-ink/55 hover:text-teal-dark transition-colors">Peta Fasilitas</a>
                <a href="{{ route('kecamatan.ranking') }}" class="text-ink/55 hover:text-teal-dark transition-colors">Hasil PROMETHEE</a>
            </div>
        </div>

        <div>
            <p class="font-display font-semibold text-ink mb-3 text-sm uppercase tracking-wide">Tentang Sistem</p>
            <div class="flex flex-col gap-2 text-sm text-ink/55">
                <span>Metode: PROMETHEE II</span>
                <span>Cakupan: 24 Kecamatan</span>
                <span>Sumber data: BPS &amp; Dinkes Kab. Probolinggo</span>
            </div>
        </div>

    </div>

    <div class="border-t border-ink/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-3">
            <span class="text-xs text-ink/40 font-mono-data">
                © 2026 SIG PROMETHEE — Politeknik Negeri Jember
            </span>

            <div class="flex items-center gap-3">
                <span class="text-xs text-ink/40 font-mono-data">Sistem Informasi Geografis PROMETHEE</span>
                <span class="text-ink/15">|</span>
                <a href="{{ route('login') }}" class="text-xs text-ink/25 hover:text-ink/50 transition-colors">
                    Admin
                </a>
            </div>
        </div>
    </div>

</footer>