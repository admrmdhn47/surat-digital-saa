<section
    id="cover-stage"
    data-stage="cover"
    class="stage-panel is-entering hidden w-full max-w-md mx-auto flex flex-col items-center text-center"
    aria-hidden="true"
    aria-label="Sampul surat"
    tabindex="-1"
>
    {{-- Ornamen garis & tangkai bunga tipis bagian atas --}}
    <div class="animate-fade-up flex items-center justify-center gap-3 mb-10 sm:mb-12 text-muted/65" aria-hidden="true">
        <span class="block w-10 sm:w-12 h-px bg-beige"></span>
        <svg class="w-5 h-5 text-rose/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 21c0-5.5 0-9.5 0-14" />
            <path d="M12 13c-2.5 0-4.5-1.6-5-4 2.6-.2 4.4 1.1 5 4Z" />
            <path d="M12 10.5c2.4 0 4.3-1.5 4.8-3.8-2.5-.2-4.2 1-4.8 3.8Z" />
            <circle cx="12" cy="5.5" r="1.4" />
        </svg>
        <span class="block w-10 sm:w-12 h-px bg-beige"></span>
    </div>

    {{-- Ilustrasi Amplop Interaktif (elemen utama Slide 5, tanpa teks tambahan) --}}
    <div class="animate-fade-up animate-delay-1 envelope-scene mb-10 sm:mb-12">
        <button
            type="button"
            data-open-letter
            class="envelope-trigger group block cursor-pointer touch-manipulation focus:outline-none focus-visible:ring-2 focus-visible:ring-rose/65 focus-visible:ring-offset-8 focus-visible:ring-offset-ivory rounded-lg"
            aria-label="{{ $letter['cover']['envelope_aria_label'] ?? 'Buka surat' }}"
        >
            <div class="envelope envelope-living" data-envelope>
                <div class="envelope-shadow" aria-hidden="true"></div>

                {{-- Bagian belakang amplop --}}
                <div class="envelope-back" aria-hidden="true"></div>

                {{-- Lembar kertas surat yang sedikit menyembul & bergerak perlahan --}}
                <div class="envelope-paper flex flex-col items-center justify-start pt-4 px-5" aria-hidden="true">
                    <span class="block w-6 h-px bg-rose/65 mb-2.5"></span>
                    <span class="block w-24 h-px bg-beige/75 mb-2"></span>
                    <span class="block w-32 h-px bg-beige/60 mb-2"></span>
                    <span class="block w-20 h-px bg-beige/45"></span>
                </div>

                {{-- Lipatan depan amplop (kiri, kanan, bawah) --}}
                <svg class="envelope-front w-full h-full" viewBox="0 0 280 188" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="0,0 140,98 0,188" fill="#EFE8DD" />
                    <polygon points="280,0 140,98 280,188" fill="#EBE2D5" />
                    <polygon points="0,188 140,88 280,188" fill="#F4EFE6" />
                    <line x1="0" y1="0" x2="140" y2="98" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.7" />
                    <line x1="280" y1="0" x2="140" y2="98" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.7" />
                    <line x1="0" y1="188" x2="140" y2="88" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.85" />
                    <line x1="280" y1="188" x2="140" y2="88" stroke="#D8C7B3" stroke-width="1" stroke-opacity="0.85" />
                    <rect x="0.5" y="0.5" width="279" height="187" rx="6" fill="none" stroke="#D8C7B3" stroke-width="1" />
                </svg>

                {{-- Kilau cahaya halus yang melintas perlahan --}}
                <div class="envelope-sheen" aria-hidden="true"></div>

                {{-- Flap atas yang terbuka 3D --}}
                <div class="envelope-flap" aria-hidden="true">
                    <svg class="w-full h-full drop-shadow-[0_4px_6px_rgba(69,56,47,0.06)]" viewBox="0 0 280 112" preserveAspectRatio="none">
                        <polygon points="1,1 279,1 140,104" fill="#F6F2EA" stroke="#D8C7B3" stroke-width="1" stroke-linejoin="round" />
                    </svg>
                </div>

                {{-- Segel lilin dusty rose dengan cahaya pulse lembut --}}
                <div class="envelope-seal" aria-hidden="true">
                    <span class="font-serif italic text-sm text-ivory/95 select-none leading-none">
                        {{ $letter['cover']['seal_initials'] ?? 'S' }}
                    </span>
                </div>
            </div>
        </button>
    </div>

    {{-- Ornamen garis tipis penyeimbang di bawah amplop --}}
    <div class="animate-fade-up animate-delay-2 flex items-center justify-center gap-3 text-muted/55" aria-hidden="true">
        <span class="block w-8 sm:w-10 h-px bg-gradient-to-r from-transparent to-beige/90"></span>
        <span class="block w-1.5 h-1.5 rounded-full bg-rose/70"></span>
        <span class="block w-8 sm:w-10 h-px bg-gradient-to-l from-transparent to-beige/90"></span>
    </div>
</section>
