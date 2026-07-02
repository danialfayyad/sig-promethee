<x-guest-layout>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --void: #050B10;
            --navy: #0B1F2A;
            --teal: #14E0C4;
            --amber: #FF9D5C;
            --violet: #8B7CFF;
        }

        .register-page-wrap {
            font-family: 'Inter', sans-serif;
            background: var(--void);
            color: #EAF2F1;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
        }

        .register-page-wrap h1, .register-page-wrap h2, .register-page-wrap .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .register-page-wrap .font-mono-data { font-family: 'JetBrains Mono', monospace; }

        /* ===== background mesh ===== */
        .register-mesh { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .register-blob { position: absolute; border-radius: 50%; filter: blur(90px); opacity: .35; animation: registerFloat 20s ease-in-out infinite; }
        .register-blob.b1 { width: 420px; height: 420px; top: -120px; right: -100px; background: var(--amber); }
        .register-blob.b2 { width: 380px; height: 380px; bottom: -140px; left: -120px; background: var(--teal); animation-duration: 24s; animation-delay: -6s; }
        @keyframes registerFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            50% { transform: translate(-30px, 20px) scale(1.06); }
        }
        .register-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 20%, black 40%, transparent 100%);
        }

        /* ===== card ===== */
        .register-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255,255,255,.04);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 28px;
            padding: 2.5rem 2.25rem;
        }

        .register-logos { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 1.5rem; }
        .register-logos img { height: 40px; width: auto; }
        .register-logo-divider { width: 1px; height: 28px; background: rgba(255,255,255,.15); }

        .register-chip {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 999px;
            background: rgba(255,157,92,.08);
            border: 1px solid rgba(255,157,92,.3);
            color: var(--amber);
            font-size: .72rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
        }
        .register-chip-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--amber); box-shadow: 0 0 8px 1px var(--amber); animation: registerBlink 1.6s ease-in-out infinite; }
        @keyframes registerBlink { 0%,100% { opacity: 1; } 50% { opacity: .3; } }

        .register-title {
            font-size: 1.9rem;
            letter-spacing: -.02em;
            color: #fff;
            font-weight: 700;
        }
        .register-gradient-text {
            background: linear-gradient(100deg, var(--amber) 0%, var(--teal) 55%, var(--violet) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .register-subtitle { color: rgba(234,242,241,.5); font-size: .9rem; }

        /* ===== form fields ===== */
        .register-field-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: rgba(234,242,241,.4);
            font-family: 'JetBrains Mono', monospace;
            margin-bottom: .4rem;
        }
        .register-input {
            width: 100%;
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 14px;
            padding: .75rem 1rem;
            color: #EAF2F1;
            font-family: 'Inter', sans-serif;
            font-size: .95rem;
            transition: border-color .25s ease, background .25s ease, box-shadow .25s ease;
        }
        .register-input::placeholder { color: rgba(234,242,241,.25); }
        .register-input:focus {
            outline: none;
            border-color: rgba(255,157,92,.5);
            background: rgba(255,157,92,.05);
            box-shadow: 0 0 0 3px rgba(255,157,92,.12);
        }

        .register-error { color: #FF8080; font-size: .8rem; margin-top: .4rem; }

        .register-field { margin-top: 1.25rem; }
        .register-field:first-of-type { margin-top: 0; }

        .register-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.75rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .register-login-link {
            font-size: .82rem;
            color: rgba(234,242,241,.5);
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color .2s ease;
        }
        .register-login-link:hover { color: var(--amber); }

        .register-submit-btn {
            position: relative;
            background: linear-gradient(90deg, var(--amber), var(--violet), var(--teal), var(--amber));
            background-size: 300% 100%;
            animation: registerGradientShift 6s ease infinite;
            color: var(--void);
            font-weight: 700;
            font-family: 'Space Grotesk', sans-serif;
            padding: .8rem 1.9rem;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            box-shadow: 0 0 0 rgba(255,157,92,0);
            transition: box-shadow .3s ease, transform .2s ease;
        }
        .register-submit-btn:hover { box-shadow: 0 0 34px -4px rgba(255,157,92,.55); transform: translateY(-2px); }
        @keyframes registerGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-footer-note {
            text-align: center;
            margin-top: 2rem;
            font-size: .78rem;
            color: rgba(234,242,241,.3);
            font-family: 'JetBrains Mono', monospace;
        }

        ::selection { background: rgba(255,157,92,.3); color: #fff; }
    </style>

    <div class="register-page-wrap">

        <div class="register-mesh">
            <div class="register-blob b1"></div>
            <div class="register-blob b2"></div>
            <div class="register-grid"></div>
        </div>

        <div class="register-card">

            <div class="register-logos">
                <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}" alt="Logo Kabupaten Probolinggo">
                <div class="register-logo-divider"></div>
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}" alt="Logo Dinas Kesehatan Kabupaten Probolinggo">
            </div>

            <div class="text-center mb-8">
                <span class="register-chip mb-4"><span class="register-chip-dot"></span>SIG Promethee</span>
                <h1 class="register-title mt-4">
                    Buat <span class="register-gradient-text">Akun Baru</span>
                </h1>
                <p class="register-subtitle mt-2">Kabupaten Probolinggo &middot; Sistem Informasi Geografis Kesehatan</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="register-field">
                    <label for="name" class="register-field-label">{{ __('Name') }}</label>
                    <input id="name" class="register-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap">
                    @error('name')
                        <p class="register-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="register-field">
                    <label for="email" class="register-field-label">{{ __('Email') }}</label>
                    <input id="email" class="register-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
                    @error('email')
                        <p class="register-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="register-field">
                    <label for="password" class="register-field-label">{{ __('Password') }}</label>
                    <input id="password" class="register-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                    @error('password')
                        <p class="register-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="register-field">
                    <label for="password_confirmation" class="register-field-label">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" class="register-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                    @error('password_confirmation')
                        <p class="register-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="register-actions">
                    <a class="register-login-link" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit" class="register-submit-btn">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>

            <p class="register-footer-note">© 2026 Politeknik Negeri Jember</p>

        </div>

    </div>

</x-guest-layout>