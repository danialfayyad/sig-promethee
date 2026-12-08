<x-guest-layout>
    <main class="min-h-screen flex items-center justify-center px-4 py-10 bg-mint">
        <div class="w-full max-w-md bg-paper border border-line rounded-2xl p-6 sm:p-8 shadow-sm">

            <div class="flex items-center justify-center gap-3 mb-6">
                <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}"
                     alt="Lambang Kabupaten Probolinggo"
                     width="40"
                     height="40"
                     class="h-10 w-auto">
                <div class="w-px h-7 bg-line" aria-hidden="true"></div>
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}"
                     alt="Logo Dinas Kesehatan Kabupaten Probolinggo"
                     width="40"
                     height="40"
                     class="h-10 w-auto">
            </div>

            <div class="text-center mb-6">
                <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1.5">
                    SIG PROMETHEE II
                </p>
                <h1 class="font-display text-2xl font-bold text-ink">
                    Masuk Panel Admin
                </h1>
                <p class="text-sm text-ink-soft mt-1">
                    Pengelolaan data faskes, kecamatan, dan perhitungan prioritas Kabupaten Probolinggo.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-5 rounded-lg border border-teal-light bg-mint px-4 py-3 text-sm text-teal-dark font-medium" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Email Admin
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="admin@probolinggokab.go.id"
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-soft/60 focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('email')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Kata Sandi
                    </label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-soft/60 focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('password')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink-soft">
                        <input id="remember_me"
                               type="checkbox"
                               name="remember"
                               class="rounded border-line text-teal-dark focus:ring-teal-dark">
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-xs font-medium text-teal-dark hover:underline" href="{{ route('password.request') }}">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white font-display font-semibold text-sm transition-colors">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-line flex items-center justify-between text-xs text-ink-soft">
                <a href="{{ route('home') }}" class="font-semibold text-teal-dark hover:underline">
                    Kembali ke Peta Publik
                </a>
                <span class="font-mono-data">© 2026 Polije</span>
            </div>

        </div>
    </main>
</x-guest-layout>
