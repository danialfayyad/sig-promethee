<x-guest-layout>
    <main class="min-h-screen flex items-center justify-center px-4 py-10 bg-mint">
        <div class="w-full max-w-md bg-paper border border-line rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="mb-5">
                <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1">
                    Verifikasi Email
                </p>
                <h1 class="font-display text-2xl font-bold text-ink">
                    Verifikasi Alamat Email
                </h1>
                <p class="text-sm text-ink-soft mt-1.5">
                    Silakan verifikasi alamat email Anda melalui tautan yang telah kami kirimkan sebelum melanjutkan.
                </p>
            </div>

            @if(session('status') == 'verification-link-sent')
                <div class="mb-4 rounded-lg border border-teal-light bg-mint px-4 py-3 text-sm text-teal-dark font-medium" role="status">
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit"
                            class="min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-dark hover:bg-teal text-white font-display font-semibold text-sm transition-colors">
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="min-h-[40px] px-3 py-2 text-sm font-semibold text-ink-soft hover:text-ink underline">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </main>
</x-guest-layout>
