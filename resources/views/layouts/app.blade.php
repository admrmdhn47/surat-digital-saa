<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#F8F5EF">

    <title>{{ $letter['meta']['title'] ?? 'Sebuah Surat' }}</title>
    <meta name="description" content="{{ $letter['meta']['description'] ?? 'Ada sebuah catatan kecil untukmu.' }}">

    {{-- Favicon & Ikon Website (Desktop, Mobile, Apple Touch Icon, Google Search) --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192x192.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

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
    {{-- Lapisan cahaya lembut, kelopak halus, & tekstur kertas --}}
    <div class="ambient-glow pointer-events-none fixed inset-0 z-0" aria-hidden="true"></div>
    <div class="ambient-motes pointer-events-none fixed inset-0 z-[5] overflow-hidden" aria-hidden="true">
        <span class="mote mote-1"></span>
        <span class="mote mote-2"></span>
        <span class="mote mote-3"></span>
        <span class="mote mote-4"></span>
        <span class="mote mote-5"></span>
    </div>
    <div class="paper-grain pointer-events-none fixed inset-0 z-10" aria-hidden="true"></div>

    {{-- Bingkai garis tipis dekoratif yang menghormati safe-area HP --}}
    <div class="safe-frame pointer-events-none fixed border border-beige/45 rounded-xs z-20" aria-hidden="true"></div>

    {{-- Konten utama --}}
    <main id="letter-app" class="letter-main relative z-30 min-h-dvh w-full flex flex-col items-center justify-center px-3.5 min-[375px]:px-5 sm:px-8">
        @yield('content')
    </main>
</body>
</html>
