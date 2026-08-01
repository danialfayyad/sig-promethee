<x-guest-layout>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-light: #F9FAFB; /* Warna background utama */
            --surface: #FFFFFF; /* Warna card */
            --text-main: #111827;
            --text-muted: #6B7280;
            --border-color: #E5E7EB;
            
            /* Warna aksen digelapkan sedikit agar kontras di latar putih */
            --teal: #0D9488; 
            --amber: #EA580C;
            --violet: #6D28D9;
        }

        .login-page-wrap {
            font-family: 'Inter', sans-serif;
            background: var(--bg-light);
            color: var(--text-main);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
        }

        .login-page-wrap h1, .login-page-wrap h2, .login-page-wrap .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .login-page-wrap .font-mono-data { font-family: 'JetBrains Mono', monospace; }

        /* ===== background mesh ===== */
        .login-mesh { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .login-blob { position: absolute; border-radius: 50%; filter: blur(90px); opacity: .15; animation: loginFloat 20s ease-in-out infinite; }
        .login-blob.b1 { width: 420px; height: 420px; top: -120px; left: -100px; background: var(--teal); }
        .login-blob.b2 { width: 380px; height: 380px; bottom: -140px; right: -120px; background: var(--violet); animation-duration: 24s; animation-delay: -6s; }
        @keyframes loginFloat {
            0%, 100% { transform: translate(0,0) scale(1); }
            50% { transform: translate(30px, -20px) scale(1.06); }
        }
        .login-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(0,0,0,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(0,0,0,.04) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 20%, black 40%, transparent 100%);
        }

        /* ===== card ===== */
        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.01);
            border-radius: 28px;
            padding: 2.5rem 2.25rem;
        }

        .login-logos { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 1.5rem; }
        .login-logos img { height: 40px; width: auto; }
        .login-logo-divider { width: 1px; height: 28px; background: var(--border-color); }

        .login-chip {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 999px;
            background: rgba(13,148,136,.08);
            border: 1px solid rgba(13,148,136,.2);
            color: var(--teal);
            font-size: .72rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
        }
        .login-chip-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); box-shadow: 0 0 8px 1px rgba(13,148,136,.5); animation: loginBlink 1.6s ease-in-out infinite; }
        @keyframes loginBlink { 0%,100% { opacity: 1; } 50% { opacity: .4; } }

        .login-title {
            font-size: 1.9rem;
            letter-spacing: -.02em;
            color: var(--text-main);
            font-weight: 700;
        }
        .login-gradient-text {
            background: linear-gradient(100deg, var(--teal) 0%, var(--amber) 55%, var(--violet) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .login-subtitle { color: var(--text-muted); font-size: .9rem; }

        /* ===== form fields ===== */
        .login-field-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #4B5563;
            font-family: 'JetBrains Mono', monospace;
            margin-bottom: .4rem;
            font-weight: 600;
        }
        .login-input {
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #D1D5DB;
            border-radius: 14px;
            padding: .75rem 1rem;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: .95rem;
            transition: border-color .25s ease, background .25s ease, box-shadow .25s ease;
        }
        .login-input::placeholder { color: #9CA3AF; }
        .login-input:focus {
            outline: none;
            border-color: var(--teal);
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(13,148,136,.15);
        }

        .login-error { color: #EF4444; font-size: .8rem; margin-top: .4rem; }
        .login-status { color: var(--teal); font-size: .85rem; margin-bottom: 1.25rem; text-align: center; }

        .login-checkbox-row { display: flex; align-items: center; gap: 8px; margin-top: 1.1rem; }
        .login-checkbox {
            appearance: none;
            width: 17px; height: 17px;
            border: 1px solid #D1D5DB;
            border-radius: 5px;
            background: #FFFFFF;
            cursor: pointer;
            position: relative;
            transition: border-color .2s ease, background .2s ease;
        }
        .login-checkbox:checked {
            background: var(--teal);
            border-color: var(--teal);
        }
        .login-checkbox:checked::after {
            content: '✓';
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; color: #FFFFFF; font-weight: 700;
        }
        .login-checkbox-label { font-size: .85rem; color: #4B5563; cursor: pointer; }

        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.75rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .login-forgot {
            font-size: .82rem;
            color: var(--text-muted);
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color .2s ease;
        }
        .login-forgot:hover { color: var(--teal); }

        .login-submit-btn {
            position: relative;
            background: linear-gradient(90deg, var(--teal), var(--violet), var(--amber), var(--teal));
            background-size: 300% 100%;
            animation: loginGradientShift 6s ease infinite;
            color: #FFFFFF;
            font-weight: 700;
            font-family: 'Space Grotesk', sans-serif;
            padding: .8rem 1.9rem;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(13,148,136,0.25);
            transition: box-shadow .3s ease, transform .2s ease;
        }
        .login-submit-btn:hover { box-shadow: 0 6px 16px rgba(13,148,136,.4); transform: translateY(-2px); }
        @keyframes loginGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-footer-note {
            text-align: center;
            margin-top: 2rem;
            font-size: .78rem;
            color: #9CA3AF;
            font-family: 'JetBrains Mono', monospace;
        }

        ::selection { background: rgba(13,148,136,.2); color: var(--text-main); }
    </style>

    <div class="login-page-wrap">

        <div class="login-mesh">
            <div class="login-blob b1"></div>
            <div class="login-blob b2"></div>
            <div class="login-grid"></div>
        </div>

        <div class="login-card">

            <div class="login-logos">
                <img src="{{ asset('images/logo-kabupaten-probolinggo.png') }}" alt="Logo Kabupaten Probolinggo">
                <div class="login-logo-divider"></div>
                <img src="{{ asset('images/logo-dinkes-probolinggo.png') }}" alt="Logo Dinas Kesehatan Kabupaten Probolinggo">
            </div>

            <div class="text-center mb-8">
                <span class="login-chip mb-4"><span class="login-chip-dot"></span>SIG Promethee</span>
                <h1 class="login-title mt-4">
                    Masuk ke <span class="login-gradient-text">Dashboard</span>
                </h1>
                <p class="login-subtitle mt-2">Kabupaten Probolinggo &middot; Sistem Informasi Geografis Kesehatan</p>
            </div>

            @if (session('status'))
                <div class="login-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="login-field-label">{{ __('Email') }}</label>
                    <input id="email" class="login-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
                    @error('email')
                        <p class="login-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5">
                    <label for="password" class="login-field-label">{{ __('Password') }}</label>
                    <input id="password" class="login-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    @error('password')
                        <p class="login-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="login-checkbox-row">
                    <input id="remember_me" type="checkbox" class="login-checkbox" name="remember">
                    <label for="remember_me" class="login-checkbox-label">{{ __('Remember me') }}</label>
                </div>

                <div class="login-actions">
                    @if (Route::has('password.request'))
                        <a class="login-forgot" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="login-submit-btn">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>

            <p class="login-footer-note">© 2026 Politeknik Negeri Jember</p>

        </div>

    </div>

</x-guest-layout>