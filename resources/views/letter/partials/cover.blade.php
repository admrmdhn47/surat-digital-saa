<section
    id="cover-stage"
    data-stage="cover"
    class="stage-panel is-active w-full max-w-md mx-auto flex flex-col items-center text-center"
    aria-label="Sampul surat"
>
    {{-- Ornamen garis & bunga minimal bagian atas --}}
    <div class="animate-fade-up flex items-center justify-center gap-3 mb-7 sm:mb-9 text-muted/65" aria-hidden="true">
        <span class="block w-10 sm:w-12 h-px bg-beige"></span>
        <svg class="w-5 h-5 text-rose/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 21c0-5.5 0-9.5 0-14" />
            <path d="M12 13c-2.5 0-4.5-1.6-5-4 2.6-.2 4.4 1.1 5 4Z" />
            <path d="M12 10.5c2.4 0 4.3-1.5 4.8-3.8-2.5-.2-4.2 1-4.8 3.8Z" />
            <circle cx="12" cy="5.5" r="1.4" />
        </svg>
        <span class="block w-10 sm:w-12 h-px bg-beige"></span>
    </div>

    {{-- Teks pembuka kecil --}}
    <p class="animate-fade-up animate-delay-1 font-serif italic text-base sm:text-lg text-muted tracking-wide leading-relaxed max-w-xs sm:max-w-sm mb-8 sm:mb-10">
        {{ $letter['cover']['eyebrow'] }}
    </p>

    {{-- Ilustrasi Amplop Interaktif --}}
    <div class="animate-fade-up animate-delay-2 envelope-scene mb-9 sm:mb-11">
        <button
            type="button"
            data-open-letter
            class="envelope-trigger group block cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60 focus-visible:ring-offset-4 focus-visible:ring-offset-ivory rounded-lg"
            aria-label="{{ $letter['cover']['button_label'] }}"
        >
            <div class="envelope" data-envelope>
                <div class="envelope-shadow" aria-hidden="true"></div>

                {{-- Bagian belakang amplop --}}
                <div class="envelope-back" aria-hidden="true"></div>

                {{-- Lembar kertas surat di dalam amplop --}}
                <div class="envelope-paper flex flex-col items-center justify-start pt-5 px-5" aria-hidden="true">
                    <span class="block w-6 h-px bg-rose/60 mb-3"></span>
                    <span class="block w-24 h-px bg-beige/70 mb-2"></span>
                    <span class="block w-32 h-px bg-beige/55 mb-2"></span>
                    <span class="block w-20 h-px bg-beige/45"></span>
                </div>

                {{-- Lipatan depan amplop (kiri, kanan, bawah) --}}
                <svg class="envelope-front w-full h-full" viewBox="0 0 280 188" preserveAspectRatio="none" aria-hidden="true">
                    {{-- Lipatan sisi kiri --}}
                    <polygon points="0,0 140,98 0,188" fill="#EFE8DD" />
                    {{-- Lipatan sisi kanan --}}
                    <polygon points="280,0 140,98 280,188" fill="#EBE2D5" />
                    {{-- Lipatan bawah --}}
                    <polygon points="0,188 140,88 280,188" fill="#F4EFE6" />
                    {{-- Garis lipatan halus --}}
                    <line x1="0" y1="0" x2="140" y2="98" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.7" />
                    <line x1="280" y1="0" x2="140" y2="98" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.7" />
                    <line x1="0" y1="188" x2="140" y2="88" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.85" />
                    <line x1="280" y1="188" x2="140" y2="88" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.85" />
                    {{-- Bingkai tipis luar --}}
                    <rect x="0.5" y="0.5" width="279" height="187" rx="6" fill="none" stroke="#D8C7B3" stroke-width="1" />
                </svg>

                {{-- Flap atas yang terbuka 3D --}}
                <div class="envelope-flap" aria-hidden="true">
                    <svg class="w-full h-full drop-shadow-[0_4px_6px_rgba(69,56,47,0.06)]" viewBox="0 0 280 112" preserveAspectRatio="none">
                        <polygon points="1,1 279,1 140,104" fill="#F6F2EA" stroke="#D8C7B3" stroke-width="1" stroke-linejoin="round" />
                    </svg>
                </div>

                {{-- Segel lilin dusty rose --}}
                <div class="envelope-seal" aria-hidden="true">
                    <span class="font-serif italic text-sm text-ivory/95 select-none leading-none">
                        {{ $letter['cover']['seal_initials'] ?? 'S' }}
                    </span>
                </div>
            </div>
        </button>
    </div>

    {{-- Teks utama cover --}}
    <h1 class="animate-fade-up animate-delay-3 font-serif font-normal text-3xl sm:text-4xl text-espresso leading-snug tracking-tight max-w-xs sm:max-w-md mb-8 sm:mb-10">
        {{ $letter['cover']['headline'] }}
    </h1>

    {{-- Tombol Buka Surat --}}
    <div class="animate-fade-up animate-delay-4 flex flex-col items-center gap-5">
        <button
            type="button"
            data-open-letter
            class="inline-flex items-center justify-center gap-2.5 min-h-12 px-8 py-3 rounded-full border border-beige bg-paper/85 text-espresso font-sans text-sm tracking-[0.08em] uppercase shadow-[0_6px_20px_-10px_rgba(69,56,47,0.22)] transition-all duration-300 ease-out hover:bg-espresso hover:text-ivory hover:border-espresso active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/60 focus-visible:ring-offset-4 focus-visible:ring-offset-ivory cursor-pointer touch-manipulation"
        >
            <span>{{ $letter['cover']['button_label'] }}</span>
            <svg class="w-3.5 h-3.5 transition-transform duration-300" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 8h10" />
                <path d="M9.5 4.5 13 8l-3.5 3.5" />
            </svg>
        </button>

        @if (!empty($letter['cover']['hint']))
            <p class="font-sans text-xs text-muted/80 tracking-wide">
                {{ $letter['cover']['hint'] }}
            </p>
        @endif
    </div>
</section>
