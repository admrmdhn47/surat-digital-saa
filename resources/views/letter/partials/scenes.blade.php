@php
    $scenes = $letter['scenes'] ?? [];
    $totalScenes = count($scenes);
    $initialProgress = $totalScenes > 0 ? round(100 / $totalScenes, 2) : 100;
@endphp

<section
    id="letter-stage"
    data-stage="letter"
    data-scene-total="{{ $totalScenes }}"
    class="stage-panel is-entering hidden w-full max-w-xl mx-auto"
    aria-hidden="true"
    aria-label="Isi surat"
    tabindex="-1"
>
    <div class="bg-paper/92 border border-beige/75 rounded-sm px-6 py-8 sm:px-11 sm:py-12 shadow-[0_20px_50px_-30px_rgba(69,56,47,0.22)]">
        {{-- Indikator progres minimalis --}}
        <header class="mb-8 sm:mb-10">
            <div class="flex items-center justify-between gap-4 mb-3">
                <div class="flex items-center gap-2 text-muted/75" aria-hidden="true">
                    <span class="block w-1.5 h-1.5 rounded-full bg-rose/75"></span>
                    <span class="block w-6 h-px bg-beige"></span>
                </div>

                <p
                    class="font-sans text-[11px] uppercase tracking-[0.2em] text-muted/85 tabular-nums"
                    data-scene-counter
                    aria-live="polite"
                >
                    {{ str_pad('1', 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) max($totalScenes, 1), 2, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            <div class="w-full h-px bg-beige/55 overflow-hidden" role="progressbar" aria-valuemin="1" aria-valuemax="{{ max($totalScenes, 1) }}" aria-valuenow="1" data-scene-progressbar>
                <div
                    class="scene-progress-fill h-full bg-rose/80"
                    style="width: {{ $initialProgress }}%"
                    data-scene-progress-fill
                ></div>
            </div>
        </header>

        {{-- Daftar scene pesan (ditampilkan bertahap satu per satu) --}}
        <div class="min-h-[15rem] sm:min-h-[17rem] flex flex-col justify-center" data-scenes-container>
            @foreach ($scenes as $index => $scene)
                <article
                    data-scene-index="{{ $index }}"
                    class="scene-item {{ $index === 0 ? 'is-scene-active' : 'hidden is-scene-entering' }}"
                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                >
                    @if (!empty($scene['label']))
                        <p class="scene-stagger scene-stagger-1 font-sans text-[11px] uppercase tracking-[0.2em] text-muted mb-3">
                            {{ $scene['label'] }}
                        </p>
                    @endif

                    @if (!empty($scene['title']))
                        <h2 class="scene-stagger scene-stagger-2 font-serif font-normal text-[1.65rem] sm:text-3xl text-espresso leading-snug tracking-tight">
                            {{ $scene['title'] }}
                        </h2>
                    @endif

                    <div class="scene-stagger scene-stagger-2 w-10 h-px bg-beige/90 my-6" aria-hidden="true"></div>

                    <div class="scene-stagger scene-stagger-3 font-serif text-[1.2rem] sm:text-[1.32rem] text-espresso/90 leading-[1.85] space-y-5 break-words">
                        @foreach ($scene['paragraphs'] ?? [] as $paragraph)
                            <p>{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Navigasi antar-scene --}}
        <footer class="mt-9 sm:mt-11 pt-6 border-t border-beige/45 flex items-center justify-between gap-3">
            <button
                type="button"
                data-scene-prev
                disabled
                aria-hidden="true"
                class="invisible pointer-events-none inline-flex items-center justify-center gap-1.5 min-h-11 px-4 py-2 rounded-full text-muted hover:text-espresso font-sans text-xs tracking-[0.1em] uppercase transition-colors duration-300 cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60 focus-visible:ring-offset-2 focus-visible:ring-offset-paper"
            >
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 8H3" />
                    <path d="M6.5 4.5 3 8l3.5 3.5" />
                </svg>
                <span>{{ $letter['navigation']['prev_label'] ?? 'Kembali' }}</span>
            </button>

            <button
                type="button"
                data-scene-next
                data-next-label="{{ $letter['navigation']['next_label'] ?? 'Lanjut membaca' }}"
                data-ending-label="{{ $letter['navigation']['to_ending_label'] ?? 'Untuk bagian terakhir...' }}"
                class="inline-flex items-center justify-center gap-2 min-h-11 px-6 py-2.5 rounded-full border border-beige bg-ivory/90 text-espresso font-sans text-xs sm:text-[13px] tracking-[0.08em] uppercase shadow-[0_6px_18px_-12px_rgba(69,56,47,0.22)] transition-all duration-300 ease-out hover:bg-espresso hover:text-ivory hover:border-espresso active:scale-[0.98] cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60 focus-visible:ring-offset-2 focus-visible:ring-offset-paper"
            >
                <span data-scene-next-text>
                    {{ $totalScenes <= 1 ? ($letter['navigation']['to_ending_label'] ?? 'Untuk bagian terakhir...') : ($letter['navigation']['next_label'] ?? 'Lanjut membaca') }}
                </span>
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 8h10" />
                    <path d="M9.5 4.5 13 8l-3.5 3.5" />
                </svg>
            </button>
        </footer>
    </div>
</section>
