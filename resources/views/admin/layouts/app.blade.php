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
            @yield('content')
        </main>

        <footer class="px-8 py-5 text-xs text-slate-400 font-mono-data border-t border-[var(--line)]">
            © 2026 Politeknik Negeri Jember &middot; SIG Promethee
        </footer>

    </div>

</div>

</body>
</html>