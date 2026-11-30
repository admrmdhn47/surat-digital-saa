/**
 * Cover-to-Letter Opening Controller
 * Mengelola satu interaksi klik amplop untuk membuka surat panjang dalam satu halaman.
 */
export function initLetterNavigation() {
    const root = document.getElementById('letter-experience');
    if (!root || root.dataset.navInitialized === 'true') {
        return;
    }

    root.dataset.navInitialized = 'true';

    const appMain = document.getElementById('letter-app');
    const coverStage = root.querySelector('[data-stage="cover"]');
    const letterStage = root.querySelector('[data-stage="letter"]');
    const envelope = root.querySelector('[data-envelope]');
    const openTrigger = root.querySelector('[data-open-letter]');

    if (!coverStage || !letterStage || !openTrigger) {
        return;
    }

    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let isTransitioning = false;

    const openLetter = () => {
        if (isTransitioning || root.dataset.currentStage !== 'cover') {
            return;
        }

        isTransitioning = true;
        openTrigger.disabled = true;
        openTrigger.setAttribute('aria-disabled', 'true');

        // Emit langsung di dalam call stack klik amplop agar musik mulai tanpa diblokir browser.
        window.dispatchEvent(new CustomEvent('letter:opened'));

        const reduced = prefersReducedMotion();
        const envelopeDuration = reduced ? 120 : 1150;
        const fadeOutDuration = reduced ? 120 : 620;

        if (envelope) {
            envelope.classList.add('is-opening');
        }

        window.setTimeout(() => {
            coverStage.classList.remove('is-active');
            coverStage.classList.add('is-leaving');

            window.setTimeout(() => {
                coverStage.classList.add('hidden');
                coverStage.setAttribute('aria-hidden', 'true');
                coverStage.classList.remove('is-leaving');

                if (appMain) {
                    appMain.classList.add('is-reading');
                }

                letterStage.classList.remove('hidden', 'is-leaving');
                letterStage.classList.add('is-entering');
                letterStage.setAttribute('aria-hidden', 'false');

                void letterStage.offsetWidth;

                letterStage.classList.remove('is-entering');
                letterStage.classList.add('is-active');

                root.dataset.currentStage = 'letter';
                isTransitioning = false;

                window.scrollTo({ top: 0, behavior: 'auto' });
                letterStage.focus({ preventScroll: true });

                window.dispatchEvent(new CustomEvent('letter:ready'));
            }, fadeOutDuration);
        }, envelopeDuration);
    };

    openTrigger.addEventListener('click', openLetter);
}
