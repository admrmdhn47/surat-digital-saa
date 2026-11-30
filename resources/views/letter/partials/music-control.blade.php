@php
    $audioControls = $letter['audio']['controls'] ?? [];
    $initialVolumePercent = (int) round(($letter['audio']['letter']['volume'] ?? 0.30) * 100);
@endphp

<aside
    id="letter-music-control"
    data-music-control
    class="music-pill is-pill-hidden fixed top-4 right-4 sm:top-6 sm:right-6 z-40 max-w-[calc(100vw-2rem)] flex items-center gap-1 sm:gap-1.5 px-2 py-1 rounded-full bg-paper/90 backdrop-blur-sm border border-beige/80 shadow-[0_10px_28px_-16px_rgba(69,56,47,0.28)]"
    aria-label="{{ $letter['audio']['letter']['label'] ?? 'Musik Latar' }}"
    aria-hidden="true"
    inert
>
    {{-- Tombol Play / Pause Musik 1 --}}
    <button
        type="button"
        data-audio-toggle
        class="inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-full text-espresso hover:bg-cream/80 transition-colors duration-200 cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60"
        aria-label="{{ $audioControls['play_label'] ?? 'Putar musik' }}"
        aria-pressed="false"
    >
        {{-- Ikon Play --}}
        <svg data-icon-play class="w-3.5 h-3.5 translate-x-[0.5px]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M4.5 3.2v9.6c0 .6.65.96 1.15.65l7.5-4.8a.76.76 0 0 0 0-1.3l-7.5-4.8a.75.75 0 0 0-1.15.65Z" />
        </svg>
        {{-- Ikon Pause --}}
        <svg data-icon-pause class="w-3.5 h-3.5 hidden" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <rect x="4" y="3" width="2.8" height="10" rx="1" />
            <rect x="9.2" y="3" width="2.8" height="10" rx="1" />
        </svg>
    </button>

    {{-- Indikator visual halus saat musik berjalan --}}
    <div class="audio-bars flex items-end gap-[2.5px] h-3.5 px-0.5" data-audio-bars aria-hidden="true">
        <span class="audio-bar audio-bar-1"></span>
        <span class="audio-bar audio-bar-2"></span>
        <span class="audio-bar audio-bar-3"></span>
    </div>

    {{-- Status singkat (muncul saat diblokir/tidak tersedia, tetap terbaca screen reader) --}}
    <span
        data-audio-status
        class="sr-only font-sans text-[11px] text-muted tracking-wide pr-1 max-w-[7.5rem] sm:max-w-[10.5rem] truncate"
        aria-live="polite"
    >
        {{ $audioControls['paused_text'] ?? 'Musik dijeda' }}
    </span>

    <span class="block w-px h-4 bg-beige/70 shrink-0" aria-hidden="true"></span>

    {{-- Tombol Mute / Unmute --}}
    <button
        type="button"
        data-audio-mute
        class="inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-full text-muted hover:text-espresso hover:bg-cream/80 transition-colors duration-200 cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60"
        aria-label="{{ $audioControls['mute_label'] ?? 'Bisukan suara' }}"
        aria-pressed="false"
    >
        {{-- Ikon Volume Aktif --}}
        <svg data-icon-volume class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3.5 8.2h2.8l3.7-3.2v10l-3.7-3.2H3.5a.8.8 0 0 1-.8-.8V9a.8.8 0 0 1 .8-.8Z" />
            <path d="M13 7.4a3.6 3.6 0 0 1 0 5.2" />
            <path d="M15.4 5.4a6.4 6.4 0 0 1 0 9.2" />
        </svg>
        {{-- Ikon Mute --}}
        <svg data-icon-muted class="w-4 h-4 hidden" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3.5 8.2h2.8l3.7-3.2v10l-3.7-3.2H3.5a.8.8 0 0 1-.8-.8V9a.8.8 0 0 1 .8-.8Z" />
            <path d="m13 8 4 4" />
            <path d="m17 8-4 4" />
        </svg>
    </button>

    {{-- Slider Volume Minimalis --}}
    <input
        type="range"
        min="0"
        max="100"
        step="1"
        value="{{ $initialVolumePercent }}"
        data-audio-volume
        class="audio-slider w-12 sm:w-16 cursor-pointer"
        aria-label="{{ $audioControls['volume_label'] ?? 'Atur volume musik' }}"
    >
</aside>
