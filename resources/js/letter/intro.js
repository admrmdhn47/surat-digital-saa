/**
 * Playful Pre-Letter Intro Controller (Slide 1–4 -> Slide 5 Cover)
 * Mengelola transisi lembut antar-slide pengantar tanpa menyentuh musik
 * maupun alur amplop/typewriter utama.
 */
export function initLetterIntro() {
    const root = document.getElementById('letter-experience');
    if (!root || root.dataset.introInitialized === 'true') {
        return;
    }

    root.dataset.introInitialized = 'true';

    const introStage = root.querySelector('[data-stage="intro"]');
    const coverStage = root.querySelector('[data-stage="cover"]');

    if (!introStage || !coverStage) {
        return;
    }

    const slides = Array.from(introStage.querySelectorAll('[data-intro-slide]'));
    if (slides.length === 0) {
        return;
    }

    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let currentIndex = 0;
    let isTransitioning = false;

    const lockSlideButtons = (slideEl, locked) => {
        slideEl.querySelectorAll('[data-intro-action]').forEach((btn) => {
            btn.disabled = locked;
            btn.setAttribute('aria-disabled', String(locked));
        });
    };

    const enterCoverStage = () => {
        const fadeOutMs = prefersReducedMotion() ? 140 : 660;

        introStage.classList.remove('is-active');
        introStage.classList.add('is-leaving');

        window.setTimeout(() => {
            introStage.classList.add('hidden');
            introStage.setAttribute('aria-hidden', 'true');
            introStage.classList.remove('is-leaving');

            coverStage.classList.remove('hidden', 'is-leaving');
            coverStage.classList.add('is-entering');
            coverStage.setAttribute('aria-hidden', 'false');

            void coverStage.offsetWidth;

            coverStage.classList.remove('is-entering');
            coverStage.classList.add('is-active');

            root.dataset.currentStage = 'cover';
            isTransitioning = false;

            window.scrollTo({ top: 0, behavior: 'auto' });
            coverStage.focus({ preventScroll: true });
        }, fadeOutMs);
    };

    const goToSlide = (targetIndex) => {
        if (targetIndex >= slides.length) {
            enterCoverStage();
            return;
        }

        const currentSlide = slides[currentIndex];
        const nextSlide = slides[targetIndex];
        const fadeOutMs = prefersReducedMotion() ? 140 : 620;

        currentSlide.classList.remove('is-intro-active');
        currentSlide.classList.add('is-intro-leaving');

        window.setTimeout(() => {
            currentSlide.classList.add('hidden');
            currentSlide.classList.remove('is-intro-leaving');
            currentSlide.setAttribute('aria-hidden', 'true');

            nextSlide.classList.remove('hidden', 'is-intro-leaving');
            nextSlide.classList.add('is-intro-entering');
            nextSlide.setAttribute('aria-hidden', 'false');

            void nextSlide.offsetWidth;

            nextSlide.classList.remove('is-intro-entering');
            nextSlide.classList.add('is-intro-active');

            currentIndex = targetIndex;
            window.scrollTo({ top: 0, behavior: 'auto' });

            window.setTimeout(() => {
                isTransitioning = false;
            }, prefersReducedMotion() ? 60 : 220);
        }, fadeOutMs);
    };

    slides.forEach((slideEl, slideIndex) => {
        const actionButtons = slideEl.querySelectorAll('[data-intro-action]');
        const responseEl = slideEl.querySelector('[data-intro-response]');

        actionButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (
                    isTransitioning ||
                    root.dataset.currentStage !== 'intro' ||
                    slideIndex !== currentIndex
                ) {
                    return;
                }

                isTransitioning = true;
                button.classList.add('is-selected');
                lockSlideButtons(slideEl, true);

                const reply = (button.dataset.introReply || '').trim();
                const nextIndex = slideIndex + 1;

                if (reply && responseEl) {
                    responseEl.textContent = reply;
                    responseEl.classList.add('is-visible');

                    const replyWaitMs = prefersReducedMotion() ? 260 : 1450;
                    window.setTimeout(() => {
                        goToSlide(nextIndex);
                    }, replyWaitMs);
                    return;
                }

                goToSlide(nextIndex);
            });
        });
    });
}
