@props([
    'variant' => 'primary',
    'icon' => 'none',
    'fullWidth' => false,
    'reply' => '',
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'intro-btn-secondary',
        'curious' => 'intro-btn-curious',
        'sincere' => 'intro-btn-sincere',
        default => 'intro-btn-primary',
    };

    $sizeClass = $fullWidth
        ? 'w-full px-3 min-[375px]:px-5 sm:px-6 gap-2 sm:gap-2.5 text-[13px] sm:text-[14px]'
        : 'min-w-[11.5rem] sm:min-w-[12.5rem] px-7 sm:px-8 gap-2.5 text-[13.5px] sm:text-[14px]';
@endphp

<button
    type="button"
    data-intro-action
    data-intro-reply="{{ $reply }}"
    {{ $attributes->merge([
        'class' => "intro-btn-base {$variantClass} {$sizeClass} inline-flex items-center justify-center min-h-[48px] sm:min-h-[52px] py-3 rounded-[14px] font-sans font-medium tracking-[0.04em] whitespace-nowrap cursor-pointer touch-manipulation select-none focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/70 focus-visible:ring-offset-3 focus-visible:ring-offset-paper",
    ]) }}
>
    <span>{{ $slot }}</span>

    @if ($icon === 'arrow-up-right')
        <svg
            class="intro-btn-icon intro-icon-diag w-3.5 h-3.5 shrink-0 opacity-90"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.45"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M4.5 11.5 11.5 4.5" />
            <path d="M5.5 4.5h6v6" />
        </svg>
    @elseif ($icon === 'arrow-right')
        <svg
            class="intro-btn-icon intro-icon-right w-3.5 h-3.5 shrink-0 opacity-90"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.45"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M3 8h10" />
            <path d="M9.5 4.5 13 8l-3.5 3.5" />
        </svg>
    @elseif ($icon === 'question')
        <svg
            class="intro-btn-icon intro-icon-tilt w-3.5 h-3.5 shrink-0 text-rose-deep"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.45"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M5.8 6.1a2.35 2.35 0 0 1 4.45.95c0 1.35-1.95 1.8-2.25 2.7" />
            <circle cx="8" cy="12.4" r="0.65" fill="currentColor" stroke="none" />
        </svg>
    @elseif ($icon === 'spark')
        <svg
            class="intro-btn-icon intro-icon-spin w-3.5 h-3.5 shrink-0 opacity-90"
            viewBox="0 0 16 16"
            fill="none"
            stroke="currentColor"
            stroke-width="1.35"
            stroke-linecap="round"
            aria-hidden="true"
        >
            <path d="M8 2.4v11.2" />
            <path d="M3.15 5.2 12.85 10.8" />
            <path d="M12.85 5.2 3.15 10.8" />
        </svg>
    @endif
</button>
