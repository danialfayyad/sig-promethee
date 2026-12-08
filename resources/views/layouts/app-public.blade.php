<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIG Fasilitas Kesehatan Kabupaten Probolinggo')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --mint: #F3F9F7;
            --paper: #FFFFFF;
            --ink: #0F2C2C;
            --ink-soft: #3F5F5B;
            --teal: #0D8C7E;
            --teal-dark: #076358;
            --teal-light: #CFEAE5;
            --coral: #E8604A;
            --amber: #E8A23D;
            --leaf: #2FAE66;
            --sky: #4E8FD1;
            --line: #E1EEEB;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--mint);
            color: var(--ink);
            overflow-x: hidden;
        }

        ::selection {
            background: rgba(13, 140, 126, 0.25);
            color: var(--ink);
        }

        .nav-glass {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
        }

        .surface-card {
            background: var(--paper);
            border: 1px solid var(--line);
            box-shadow: 0 12px 30px -24px rgba(15, 44, 44, 0.24);
        }

        #loadingMap {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.92);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }

        .safe-pb {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-mint text-ink antialiased pb-20 md:pb-0">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-teal-dark focus:text-white focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    @include('partials.navbar')

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.bottom-nav')

    @stack('scripts')
</body>
</html>
