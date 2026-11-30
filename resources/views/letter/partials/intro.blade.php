@php
    $intro = $letter['intro'] ?? [];
    $slides = $intro['slides'] ?? [];
@endphp

<section
    id="intro-stage"
    data-stage="intro"
    class="stage-panel is-active w-full max-w-md mx-auto flex flex-col items-center text-center"
    aria-label="Pengantar interaktif"
>
    @foreach ($slides as $index => $slide)
        @php
            $step = (int) ($slide['step'] ?? ($index + 1));
            $isSincere = ($slide['mood'] ?? 'playful') === 'sincere';
            $hasChoices = !empty($slide['choices']);
            $button = $slide['button'] ?? null;
        @endphp

        <article
            data-intro-slide="{{ $index }}"
            data-intro-step="{{ $step }}"
            data-intro-mood="{{ $slide['mood'] ?? 'playful' }}"
            class="intro-slide intro-step-{{ $step }} {{ $index === 0 ? 'is-intro-active' : 'hidden is-intro-entering' }} w-full"
            aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
        >
            <div class="intro-card {{ $isSincere ? 'intro-card-sincere' : 'intro-card-playful' }} relative overflow-hidden rounded-xs px-6 py-10 min-[375px]:px-8 min-[375px]:py-12 sm:px-11 sm:py-14">
                {{-- Ornamen tipis minimal & teaser garis amplop halus khusus Slide 4 (non-interaktif) --}}
                @if ($isSincere)
                    <div class="intro-reveal intro-reveal-ornament flex flex-col items-center justify-center gap-3.5 mb-8 text-muted/60" aria-hidden="true">
                        <svg
                            class="intro-envelope-teaser pointer-events-none w-9 h-7 text-rose-deep/55"
                            viewBox="0 0 36 26"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="0.95"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect x="1.5" y="2.5" width="33" height="21" rx="2.5" />
                            <path d="M2.5 3.5 18 14.5 33.5 3.5" />
                        </svg>
                        <div class="flex items-center justify-center gap-3">
                            <span class="block w-10 h-px bg-gradient-to-r from-transparent to-beige"></span>
                            <span class="block w-1.5 h-1.5 rounded-full bg-rose/80"></span>
                            <span class="block w-10 h-px bg-gradient-to-l from-transparent to-beige"></span>
                        </div>
                    </div>
                @else
                    <div class="intro-reveal intro-reveal-ornament flex items-center justify-center gap-3 mb-8 text-muted/50" aria-hidden="true">
                        <span class="block w-8 h-px bg-gradient-to-r from-transparent to-beige/85"></span>
                        <span class="block w-1 h-1 rounded-full bg-muted/55"></span>
                        <span class="block w-8 h-px bg-gradient-to-l from-transparent to-beige/85"></span>
                    </div>
                @endif

                {{-- Teks utama slide dengan tipografi editorial Cormorant Garamond --}}
                <div class="space-y-4 sm:space-y-5 mb-9">
                    @foreach ($slide['lines'] ?? [] as $lineIndex => $line)
                        @php
                            $isFirstLine = $lineIndex === 0;
                            $renderedLine = ($step === 1 && $isFirstLine)
                                ? str_replace('Saa', '<em class="italic font-normal text-espresso">Saa</em>', e($line))
                                : e($line);
                        @endphp
                        <p class="intro-reveal intro-line-{{ $lineIndex + 1 }} font-serif {{ $isFirstLine ? 'text-[1.85rem] min-[375px]:text-[2.1rem] sm:text-[2.45rem] font-normal text-espresso leading-[1.24] tracking-[-0.01em]' : 'text-[1.22rem] min-[375px]:text-[1.34rem] sm:text-[1.46rem] font-normal text-espresso/86 leading-[1.6] tracking-[0.005em]' }} break-words text-balance">
                            {!! $renderedLine !!}
                        </p>
                    @endforeach
                </div>

                {{-- Slot respons singkat (tinggi tetap agar tidak terjadi layout jump) --}}
                @if ($hasChoices || !empty($button['response']))
                    <div class="min-h-[2.75rem] flex items-center justify-center mb-5 px-2">
                        <p
                            data-intro-response
                            class="intro-response font-serif italic text-[1.16rem] sm:text-[1.26rem] text-rose-deep leading-snug"
                            aria-live="polite"
                        ></p>
                    </div>
                @endif

                {{-- Tombol interaktif editorial dengan identitas visual khusus per slide --}}
                <div class="intro-reveal intro-reveal-actions {{ $hasChoices ? 'grid grid-cols-2 gap-2.5 sm:gap-3.5 max-w-[21rem] sm:max-w-[22.5rem] mx-auto' : 'flex flex-col items-center' }} w-full">
                    @if ($hasChoices)
                        @foreach ($slide['choices'] as $choiceIndex => $choice)
                            <x-intro-button
                                :variant="$choiceIndex === 0 ? 'primary' : 'secondary'"
                                :icon="$choiceIndex === 0 ? 'arrow-up-right' : 'question'"
                                :full-width="true"
                                :reply="$choice['response'] ?? ''"
                            >
                                {{ $choice['label'] }}
                            </x-intro-button>
                        @endforeach
                    @elseif ($button)
                        @php
                            $singleVariant = match ($step) {
                                3 => 'curious',
                                4 => 'sincere',
                                default => 'primary',
                            };
                            $singleIcon = match ($step) {
                                2 => 'arrow-right',
                                3 => 'spark',
                                4 => 'arrow-up-right',
                                default => 'arrow-right',
                            };
                        @endphp
                        <x-intro-button
                            :variant="$singleVariant"
                            :icon="$singleIcon"
                            :full-width="false"
                            :reply="$button['response'] ?? ''"
                        >
                            {{ $button['label'] }}
                        </x-intro-button>
                    @endif
                </div>
            </div>
        </article>
    @endforeach
</section>
