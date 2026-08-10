<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Dashboard Admin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        :root {
            --ink: #0B1F2A;
            --teal: #0E9E8C;
            --teal-light: #14E0C4;
            --amber: #FF9D5C;
            --violet: #8B7CFF;
            --bg: #F4F7F8;
            --line: #E7ECEE;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--ink);
        }
        h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }
        ::selection { background: rgba(14,158,140,.18); color: var(--ink); }
    </style>
</head>

<body class="antialiased">

<div class="flex min-h-screen">

    @include('admin.layouts.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        @include('admin.layouts.navbar')

        <main class="p-6 md:p-8 flex-1">

                @if(session('success'))
                    <div class="mb-6 flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                
            @yield('content')
        </main>

        <footer class="px-8 py-5 text-xs text-slate-400 font-mono-data border-t border-[var(--line)]">
            © 2026 Politeknik Negeri Jember &middot; SIG Promethee
        </footer>

    </div>

</div>

</body>
</html>