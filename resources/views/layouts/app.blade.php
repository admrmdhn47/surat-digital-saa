<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#F8F5EF">

    <title>{{ $letter['meta']['title'] ?? 'Sebuah Surat' }}</title>
    <meta name="description" content="{{ $letter['meta']['description'] ?? 'Ada sebuah catatan kecil untukmu.' }}">

    {{-- Open Graph netral untuk preview link WhatsApp --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $letter['meta']['og_title'] ?? ($letter['meta']['title'] ?? 'Sebuah Surat') }}">
    <meta property="og:description" content="{{ $letter['meta']['og_description'] ?? ($letter['meta']['description'] ?? '') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $letter['meta']['og_title'] ?? ($letter['meta']['title'] ?? 'Sebuah Surat') }}">
    <meta name="twitter:description" content="{{ $letter['meta']['og_description'] ?? ($letter['meta']['description'] ?? '') }}">

    {{-- Google Fonts: Cormorant Garamond (serif puitis) & DM Sans (UI bersih) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ivory text-espresso font-sans antialiased selection:bg-rose/25 selection:text-espresso overflow-x-hidden min-h-dvh relative">
    {{-- Lapisan cahaya lembut & tekstur kertas halus --}}
    <div class="ambient-glow pointer-events-none fixed inset-0 z-0" aria-hidden="true"></div>
    <div class="paper-grain pointer-events-none fixed inset-0 z-10" aria-hidden="true"></div>

    {{-- Bingkai garis tipis dekoratif di layar lebih lebar --}}
    <div class="pointer-events-none fixed inset-3 sm:inset-5 md:inset-7 border border-beige/45 rounded-xs z-20" aria-hidden="true"></div>

    {{-- Konten utama --}}
    <main id="letter-app" class="relative z-30 min-h-dvh w-full flex flex-col items-center justify-center px-5 pt-16 pb-10 sm:px-8 sm:py-14">
        @yield('content')
    </main>
</body>
</html>
