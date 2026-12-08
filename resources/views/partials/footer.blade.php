<footer class="border-t border-line bg-paper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid md:grid-cols-4 gap-8">

        <div class="md:col-span-2">
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}"
                     alt="Logo Dinas Kesehatan Kabupaten Probolinggo"
                     width="40"
                     height="40"
                     class="h-10 w-auto">
                <div>
                    <p class="font-display font-semibold text-ink">Dinas Kesehatan</p>
                    <p class="text-sm text-ink-soft">Kabupaten Probolinggo</p>
                </div>
            </div>
            <p class="text-sm text-ink-soft max-w-md leading-relaxed">
                Jl. Panglima Sudirman No. 403, Kraksaan, Kabupaten Probolinggo, Jawa Timur 67282
            </p>
            <div class="flex flex-col gap-1.5 mt-3 text-sm text-ink-soft">
                <span>Email: dinkes@probolinggokab.go.id</span>
                <span>Telepon: (0335) 841117</span>
            </div>
        </div>

        <div>
            <p class="font-display font-semibold text-ink mb-3 text-sm">Menu</p>
            <div class="flex flex-col gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-ink-soft hover:text-teal-dark transition-colors">Peta Sebaran</a>
                <a href="{{ route('kecamatan.ranking') }}" class="text-ink-soft hover:text-teal-dark transition-colors">Peringkat Kecamatan</a>
                <a href="{{ route('login') }}" class="text-ink-soft hover:text-teal-dark transition-colors">Masuk Petugas</a>
            </div>
        </div>

        <div>
            <p class="font-display font-semibold text-ink mb-3 text-sm">Informasi</p>
            <div class="flex flex-col gap-2 text-sm text-ink-soft">
                <span>Cakupan: 24 Kecamatan</span>
                <span>Data: BPS &amp; Dinas Kesehatan Kab. Probolinggo</span>
            </div>
        </div>

    </div>

    <div class="border-t border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center gap-3 text-xs text-ink-soft">
            <span>
                © 2026 Peta Layanan Kesehatan Kabupaten Probolinggo
            </span>
            <span>
                Politeknik Negeri Jember
            </span>
        </div>
    </div>
</footer>
