<x-guest-layout>
    <main class="min-h-screen flex items-center justify-center px-4 py-10 bg-mint">
        <div class="w-full max-w-md bg-paper border border-line rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="mb-5">
                <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1">
                    Pemulihan Akun
                </p>
                <h1 class="font-display text-2xl font-bold text-ink">
                    Atur Ulang Kata Sandi
                </h1>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email', $request->email) }}"
                           required
                           autofocus
                           autocomplete="username"
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('email')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('password')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                        Konfirmasi Kata Sandi
                    </label>
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2.5 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    @error('password_confirmation')
                        <p class="text-xs text-[#C43B27] font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white font-display font-semibold text-sm transition-colors">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </main>
</x-guest-layout>
