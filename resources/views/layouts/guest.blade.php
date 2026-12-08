<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIG PROMETHEE') }}</title>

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
                --line: #E1EEEB;
            }
            ::selection { background: rgba(13, 140, 126, 0.25); color: var(--ink); }
        </style>
    </head>
    <body class="min-h-screen bg-mint text-ink font-sans antialiased">
        {{ $slot }}
    </body>
</html>
