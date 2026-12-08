<x-guest-layout>
    <main class="min-h-screen flex items-center justify-center px-4 py-10 bg-mint">
        <div class="w-full max-w-md bg-paper border border-line rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="mb-5">
                <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1">
                    Pemulihan Akun
                </p>
                <h1 class="font-display text-2xl font-bold text-ink">
                    Lupa Kata Sandi
                </h1>
                <p class="text-sm text-ink-soft mt-1.5">
                    Masukkan alamat email akun admin Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                </p>
            </div>

            @if(session('status'))
                <div class="mb-4 rounded-lg border border-teal-light bg-mint px-4 py-3 text-sm text-teal-dark font-medium" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('email')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white font-display font-semibold text-sm transition-colors">
                    Kirim Tautan Atur Ulang
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-line text-xs">
                <a href="{{ route('login') }}" class="font-semibold text-teal-dark hover:underline">
                    Kembali ke halaman masuk
                </a>
            </div>
        </div>
    </main>
</x-guest-layout>
