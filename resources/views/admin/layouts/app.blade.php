<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - SIG PROMETHEE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ink: #0F2C2C;
            --ink-soft: #3F5F5B;
            --teal: #0D8C7E;
            --teal-dark: #076358;
            --teal-light: #CFEAE5;
            --coral: #E8604A;
            --amber: #E8A23D;
            --bg: #F3F9F7;
            --line: #E1EEEB;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
        }
        h1, h2, h3, .font-display { font-family: 'Space Grotesk', system-ui, sans-serif; }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }
        ::selection { background: rgba(13, 140, 126, 0.25); color: var(--ink); }
    </style>
</head>

<body class="antialiased bg-mint text-ink">

<div class="flex min-h-screen">

    @include('admin.layouts.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        @include('admin.layouts.navbar')

        <main class="p-4 sm:p-6 md:p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm" role="status">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-800 p-4 text-sm" role="alert">
                    <p class="font-semibold mb-1">Periksa kembali input berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 sm:px-8 py-4 text-xs text-ink-soft font-mono-data border-t border-line bg-paper">
            © 2026 Politeknik Negeri Jember · SIG PROMETHEE
        </footer>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const openBtn = document.getElementById('adminSidebarOpen');
    const closeBtn = document.getElementById('adminSidebarClose');

    function setSidebar(open) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (openBtn) openBtn.addEventListener('click', () => setSidebar(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setSidebar(false));
    if (backdrop) backdrop.addEventListener('click', () => setSidebar(false));

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            setSidebar(false);
            document.querySelectorAll('[role="dialog"]:not(.hidden)').forEach(function (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
        }
    });
});
</script>

</body>
</html>
