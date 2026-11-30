@php
    $endingIntro = $letter['ending_intro'] ?? [];
    $endingFinal = $letter['ending_final'] ?? [];
    $song = $letter['song'] ?? [];
    $audioControls = $letter['audio']['controls'] ?? [];
    $endingVolumePercent = (int) round(($letter['audio']['ending']['volume'] ?? 0.65) * 100);
@endphp

<section
    id="ending-stage"
    data-stage="ending"
    class="stage-panel is-entering hidden w-full max-w-lg mx-auto text-center"
    aria-hidden="true"
    aria-label="Halaman penutup surat"
    tabindex="-1"
>
    <article class="ending-card relative overflow-hidden bg-paper/92 border border-beige/75 rounded-sm px-6 py-10 sm:px-11 sm:py-13 shadow-[0_22px_55px_-32px_rgba(69,56,47,0.24)]">
        {{-- Cahaya ambient hangat sangat lembut di dalam kartu penutup --}}
        <div class="ending-ambient pointer-events-none absolute inset-0 z-0" aria-hidden="true"></div>

        <div class="relative z-10 flex flex-col items-center">
            {{-- Ornamen garis & tangkai bunga tipis minimalis --}}
            <div class="ending-stagger ending-stagger-1 flex items-center justify-center gap-3 mb-7 text-muted/65" aria-hidden="true">
                <span class="block w-9 sm:w-12 h-px bg-beige"></span>
                <svg class="w-4 h-4 text-rose/85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20V8" />
                    <path d="M12 13.5c-2.2 0-3.9-1.4-4.4-3.5 2.3-.2 3.9 1 4.4 3.5Z" />
                    <path d="M12 11c2.2 0 3.9-1.4 4.4-3.5-2.3-.2-3.9 1-4.4 3.5Z" />
                    <circle cx="12" cy="6" r="1.4" />
                </svg>
                <span class="block w-9 sm:w-12 h-px bg-beige"></span>
            </div>

            {{-- Bagian B: Kalimat Penutup --}}
            @if (!empty($endingFinal['eyebrow']))
                <p class="ending-stagger ending-stagger-1 font-sans text-[11px] uppercase tracking-[0.22em] text-muted/85 mb-3">
                    {{ $endingFinal['eyebrow'] }}
                </p>
            @endif

            @if (!empty($endingIntro['lead']))
                <p class="ending-stagger ending-stagger-1 font-serif italic text-lg sm:text-xl text-muted leading-relaxed mb-4">
                    {{ $endingIntro['lead'] }}
                </p>
            @endif

            @if (!empty($endingFinal['closing_message']))
                <blockquote class="ending-stagger ending-stagger-2 font-serif font-normal text-[1.4rem] sm:text-[1.65rem] text-espresso leading-[1.65] tracking-tight max-w-md mx-auto mb-5 break-words">
                    {!! nl2br(e($endingFinal['closing_message'])) !!}
                </blockquote>
            @endif

            @if (!empty($endingIntro['sublead']))
                <p class="ending-stagger ending-stagger-2 font-serif italic text-base sm:text-lg text-muted/90 leading-relaxed mb-8">
                    {{ $endingIntro['sublead'] }}
                </p>
            @endif

            {{-- Bagian C: Lagu Penutup ("Jatuh Suka" — Tulus) --}}
            <div
                class="ending-stagger ending-stagger-3 ending-song-box w-full max-w-sm mx-auto rounded-sm bg-cream/45 border border-beige/70 px-5 py-6 sm:px-7 sm:py-7 mb-9 transition-colors duration-700"
                data-ending-player
            >
                <div class="flex items-center justify-center gap-2 mb-3 text-rose-deep/80" aria-hidden="true">
                    <span class="block w-4 h-px bg-beige"></span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 14.5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                        <path d="M16 13a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                        <path d="M8 14.5V5.6l8-1.6v9" />
                    </svg>
                    <span class="block w-4 h-px bg-beige"></span>
                </div>

                <h2 class="font-serif font-normal text-2xl sm:text-[1.85rem] text-espresso leading-snug tracking-tight">
                    {{ $song['title'] ?? '' }}
                </h2>
                <p class="font-sans text-[11px] uppercase tracking-[0.22em] text-muted mt-1">
                    {{ $song['artist'] ?? '' }}
                </p>

                <div class="mt-6 flex flex-col items-center gap-4">
                    <button
                        type="button"
                        data-ending-play
                        class="inline-flex items-center justify-center gap-2.5 min-h-12 px-7 py-3 rounded-full border border-espresso/85 bg-espresso text-ivory font-sans text-xs sm:text-[13px] tracking-[0.1em] uppercase shadow-[0_10px_24px_-14px_rgba(69,56,47,0.42)] transition-all duration-300 ease-out hover:bg-espresso/90 active:scale-[0.98] cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/70 focus-visible:ring-offset-4 focus-visible:ring-offset-cream"
                        aria-label="{{ $endingIntro['play_button'] ?? 'Putar lagu' }}"
                        aria-pressed="false"
                    >
                        <svg data-ending-icon-play class="w-3.5 h-3.5 translate-x-[0.5px]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path d="M4.5 3.2v9.6c0 .6.65.96 1.15.65l7.5-4.8a.76.76 0 0 0 0-1.3l-7.5-4.8a.75.75 0 0 0-1.15.65Z" />
                        </svg>
                        <svg data-ending-icon-pause class="w-3.5 h-3.5 hidden" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <rect x="4" y="3" width="2.8" height="10" rx="1" />
                            <rect x="9.2" y="3" width="2.8" height="10" rx="1" />
                        </svg>
                        <span data-ending-play-text>{{ $endingIntro['play_button'] ?? 'Putar lagu' }}</span>
                    </button>

                    {{-- Kontrol sekunder: indikator lembut, mute/unmute, volume --}}
                    <div class="flex items-center justify-center gap-3 text-muted">
                        <div class="audio-bars flex items-end gap-[2.5px] h-3.5" data-ending-bars aria-hidden="true">
                            <span class="audio-bar audio-bar-1"></span>
                            <span class="audio-bar audio-bar-2"></span>
                            <span class="audio-bar audio-bar-3"></span>
                        </div>

                        <button
                            type="button"
                            data-ending-mute
                            class="inline-flex items-center justify-center w-11 h-11 rounded-full text-muted hover:text-espresso hover:bg-ivory/80 transition-colors duration-200 cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60"
                            aria-label="{{ $audioControls['mute_label'] ?? 'Bisukan suara' }}"
                            aria-pressed="false"
                        >
                            <svg data-icon-volume class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.5 8.2h2.8l3.7-3.2v10l-3.7-3.2H3.5a.8.8 0 0 1-.8-.8V9a.8.8 0 0 1 .8-.8Z" />
                                <path d="M13 7.4a3.6 3.6 0 0 1 0 5.2" />
                                <path d="M15.4 5.4a6.4 6.4 0 0 1 0 9.2" />
                            </svg>
                            <svg data-icon-muted class="w-4 h-4 hidden" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.5 8.2h2.8l3.7-3.2v10l-3.7-3.2H3.5a.8.8 0 0 1-.8-.8V9a.8.8 0 0 1 .8-.8Z" />
                                <path d="m13 8 4 4" />
                                <path d="m17 8-4 4" />
                            </svg>
                        </button>

                        <input
                            type="range"
                            min="0"
                            max="100"
                            step="1"
                            value="{{ $endingVolumePercent }}"
                            data-ending-volume
                            class="audio-slider w-20 cursor-pointer"
                            aria-label="{{ $audioControls['volume_label'] ?? 'Atur volume musik' }}"
                        >
                    </div>

                    <p
                        data-ending-status
                        class="font-sans text-xs text-muted/85 min-h-[1.25rem]"
                        aria-live="polite"
                    ></p>
                </div>
            </div>

            {{-- Bagian D: Kalimat Kecil di Bawah & Tanda Tangan --}}
            <footer class="ending-stagger ending-stagger-4 w-full max-w-sm mx-auto space-y-2.5 text-center">
                @if (!empty($endingFinal['footnote']))
                    <p class="font-sans text-xs sm:text-[13px] text-muted leading-relaxed">
                        {{ $endingFinal['footnote'] }}
                    </p>
                @endif

                @foreach ($endingFinal['lines'] ?? [] as $line)
                    <p class="font-sans text-xs sm:text-[13px] text-muted/85 leading-relaxed">
                        {{ $line }}
                    </p>
                @endforeach

                @if (!empty($endingFinal['signature']))
                    <p class="font-serif italic text-base sm:text-lg text-espresso/85 pt-2">
                        {{ $endingFinal['signature'] }}
                    </p>
                @endif
            </footer>

            {{-- Tombol kembali yang sangat halus ke scene terakhir --}}
            <div class="ending-stagger ending-stagger-4 mt-9 pt-6 border-t border-beige/45 w-full flex justify-center">
                <button
                    type="button"
                    data-ending-prev
                    class="inline-flex items-center justify-center gap-1.5 min-h-11 px-5 py-2 rounded-full text-muted hover:text-espresso hover:bg-cream/65 font-sans text-xs tracking-[0.12em] uppercase transition-colors duration-300 cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60 focus-visible:ring-offset-2 focus-visible:ring-offset-paper"
                    aria-label="{{ $letter['navigation']['prev_label'] ?? 'Kembali' }}"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M13 8H3" />
                        <path d="M6.5 4.5 3 8l3.5 3.5" />
                    </svg>
                    <span>{{ $letter['navigation']['prev_label'] ?? 'Kembali' }}</span>
                </button>
            </div>
        </div>
    </article>
</section>
