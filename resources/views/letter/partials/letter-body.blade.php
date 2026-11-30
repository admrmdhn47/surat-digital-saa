<section
    id="letter-stage"
    data-stage="letter"
    class="stage-panel is-entering hidden w-full max-w-[39rem] mx-auto my-2 sm:my-6"
    aria-hidden="true"
    aria-label="Isi surat"
    tabindex="-1"
>
    <article class="letter-sheet relative overflow-hidden rounded-xs px-5 py-9 min-[375px]:px-7 min-[375px]:py-11 sm:px-14 sm:py-16">
        {{-- Tekstur serat kertas premium yang sangat halus di dalam kartu --}}
        <div class="letter-sheet-grain pointer-events-none absolute inset-0 z-0" aria-hidden="true"></div>

        {{-- Bingkai tipis bagian dalam kertas surat --}}
        <div class="letter-inner-frame pointer-events-none absolute inset-2.5 sm:inset-4 border border-beige/45 rounded-[2px] z-0" aria-hidden="true"></div>

        {{-- Ornamen botanical tipis di sudut kanan atas (tidak menutupi teks) --}}
        <svg
            class="pointer-events-none absolute top-3 right-3 sm:top-5 sm:right-5 w-16 h-16 sm:w-24 sm:h-24 text-rose/35 z-0"
            viewBox="0 0 120 120"
            fill="none"
            stroke="currentColor"
            stroke-width="0.95"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M108 12C92 22 78 38 66 58" />
            <path d="M90 26C86 17 77 12 68 13C71 22 79 27 90 26Z" />
            <path d="M84 36C94 37 102 43 105 52C95 51 87 46 84 36Z" />
            <path d="M74 46C67 39 58 37 50 40C55 48 64 50 74 46Z" />
            <circle cx="62" cy="64" r="1.6" fill="currentColor" stroke="none" opacity="0.65" />
            <circle cx="102" cy="18" r="1.4" fill="currentColor" stroke="none" opacity="0.55" />
        </svg>

        {{-- Ornamen botanical tipis di sudut kiri bawah (tidak menutupi teks) --}}
        <svg
            class="pointer-events-none absolute bottom-3 left-3 sm:bottom-5 sm:left-5 w-16 h-16 sm:w-24 sm:h-24 text-muted/30 z-0"
            viewBox="0 0 120 120"
            fill="none"
            stroke="currentColor"
            stroke-width="0.95"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M12 108C28 98 42 82 54 62" />
            <path d="M30 94C34 103 43 108 52 107C49 98 41 93 30 94Z" />
            <path d="M36 84C26 83 18 77 15 68C25 69 33 74 36 84Z" />
            <path d="M46 74C53 81 62 83 70 80C65 72 56 70 46 74Z" />
            <circle cx="58" cy="56" r="1.5" fill="currentColor" stroke="none" opacity="0.55" />
        </svg>

        <div class="relative z-10">
            {{-- Ornamen artistik bagian atas surat di atas "Hai, apa kabar?..." --}}
            <header class="flex flex-col items-center justify-center mb-9 min-[375px]:mb-10 sm:mb-12" aria-hidden="true">
                <div class="flex items-center justify-center gap-3.5 text-muted/65">
                    <span class="block w-10 sm:w-14 h-px bg-gradient-to-r from-transparent via-beige to-beige"></span>
                    <svg class="w-7 h-7 text-rose-deep/75" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 30V11" />
                        <path d="M18 22.5c-3.6 0-6.4-2.3-7.2-5.6 3.7-.3 6.3 1.5 7.2 5.6Z" />
                        <path d="M18 19c3.6 0 6.4-2.3 7.2-5.6-3.7-.3-6.3 1.5-7.2 5.6Z" />
                        <path d="M18 11c-2.2-1.8-2.6-4.5-1.2-6.5 1.2 1.2 1.8 2.6 1.2 6.5Z" />
                        <path d="M18 11c2.2-1.8 2.6-4.5 1.2-6.5-1.2 1.2-1.8 2.6-1.2 6.5Z" />
                        <circle cx="18" cy="9.5" r="1.15" fill="currentColor" stroke="none" />
                    </svg>
                    <span class="block w-10 sm:w-14 h-px bg-gradient-to-l from-transparent via-beige to-beige"></span>
                </div>
            </header>

            {{-- Area seluruh isi surat (satu halaman panjang dengan efek mengetik) --}}
            <div
                data-typewriter-output
                class="letter-prose font-serif text-[1.125rem] min-[375px]:text-[1.22rem] sm:text-[1.35rem] text-espresso/92 leading-[1.88] min-[375px]:leading-[1.92] sm:leading-[1.95] space-y-5 min-[375px]:space-y-6 sm:space-y-7 break-words"
            ></div>

            {{-- Dekorasi penutup halus yang muncul lembut setelah tanda tangan selesai diketik --}}
            <div class="letter-ending-flourish mt-10 sm:mt-12 pt-6 flex items-center justify-center gap-3 text-muted/55" aria-hidden="true">
                <span class="block w-10 sm:w-14 h-px bg-gradient-to-r from-transparent to-beige/90"></span>
                <span class="block w-1.5 h-1.5 rounded-full bg-rose/70"></span>
                <span class="block w-1 h-1 rounded-full bg-beige"></span>
                <span class="block w-1.5 h-1.5 rounded-full bg-rose/70"></span>
                <span class="block w-10 sm:w-14 h-px bg-gradient-to-l from-transparent to-beige/90"></span>
            </div>

            {{-- Fallback bila JavaScript dinonaktifkan --}}
            <noscript>
                <div class="letter-prose font-serif text-[1.125rem] min-[375px]:text-[1.22rem] sm:text-[1.35rem] text-espresso/92 leading-[1.88] min-[375px]:leading-[1.92] sm:leading-[1.95] space-y-5 min-[375px]:space-y-6 sm:space-y-7 break-words">
                    @foreach ($letter['content']['paragraphs'] ?? [] as $paragraph)
                        <p class="{{ in_array($paragraph['style'] ?? 'body', ['italic', 'quote'], true) ? 'italic text-espresso/90' : '' }}">{{ $paragraph['text'] }}</p>
                    @endforeach

                    @if (!empty($letter['content']['signature']))
                        <p class="pt-6 text-right italic text-espresso/85">{{ $letter['content']['signature'] }}</p>
                    @endif
                </div>
            </noscript>
        </div>
    </article>
</section>
