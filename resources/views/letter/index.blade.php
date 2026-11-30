@extends('layouts.app')

@php
    $audioConfig = [
        'letter' => [
            'src' => asset($letter['audio']['letter']['path'] ?? 'audio/letter-music.mp3'),
            'volume' => (float) ($letter['audio']['letter']['volume'] ?? 0.30),
            'label' => $letter['audio']['letter']['label'] ?? 'Musik Latar',
        ],
        'ending' => [
            'src' => asset($letter['audio']['ending']['path'] ?? 'audio/jatuh-suka.mp3'),
            'volume' => (float) ($letter['audio']['ending']['volume'] ?? 0.65),
            'label' => $letter['audio']['ending']['label'] ?? 'Jatuh Suka — Tulus',
        ],
        'fadeDurationMs' => (int) ($letter['audio']['fade_duration_ms'] ?? 1800),
        'controls' => $letter['audio']['controls'] ?? [],
    ];
@endphp

@section('content')
    <div
        id="letter-experience"
        class="w-full flex flex-col items-center justify-center"
        data-current-stage="cover"
        data-audio-config='@json($audioConfig)'
    >
        {{-- Kontrol Musik Minimalis (Musik 1 — Latar Membaca) --}}
        @include('letter.partials.music-control')

        {{-- Halaman 1: Cover / Opening --}}
        @include('letter.partials.cover')

        {{-- Halaman 2: Scene Pesan Bertahap --}}
        @include('letter.partials.scenes')

        {{-- Halaman Penutup (Ending Page & Lagu "Jatuh Suka") --}}
        @include('letter.partials.ending')
    </div>
@endsection
