@extends('layouts.app')

@php
    $audioConfig = [
        'letter' => [
            'src' => asset($letter['audio']['letter']['path'] ?? 'audio/letter-music.mp3'),
            'volume' => (float) ($letter['audio']['letter']['volume'] ?? 0.28),
            'label' => $letter['audio']['letter']['label'] ?? 'Musik Latar',
        ],
        'fadeInMs' => (int) ($letter['audio']['fade_in_ms'] ?? 3000),
        'controls' => $letter['audio']['controls'] ?? [],
    ];

    $letterPayload = [
        'paragraphs' => $letter['content']['paragraphs'] ?? [],
        'signature' => $letter['content']['signature'] ?? '',
        'typewriter' => $letter['typewriter'] ?? [],
    ];
@endphp

@section('content')
    <div
        id="letter-experience"
        class="w-full flex flex-col items-center justify-center"
        data-current-stage="intro"
        data-audio-config='@json($audioConfig)'
        data-letter-content='@json($letterPayload)'
    >
        {{-- Kontrol Musik Minimalis (Play/Pause & Mute/Unmute saja) --}}
        @include('letter.partials.music-control')

        {{-- Slide 1–4: Interactive Intro Sebelum Surat Utama --}}
        @include('letter.partials.intro')

        {{-- Slide 5: Cover Amplop Surat Utama --}}
        @include('letter.partials.cover')

        {{-- Satu Halaman Surat Panjang --}}
        @include('letter.partials.letter-body')
    </div>
@endsection
