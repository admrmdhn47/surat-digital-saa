/**
 * Navigation & Reading Sequence Controller
 * Mengelola animasi pembukaan amplop, perpindahan scene bertahap,
 * indikator progres, dan transisi menuju halaman penutup.
 */
export function initLetterNavigation() {
    const root = document.getElementById('letter-experience');
    if (!root || root.dataset.navInitialized === 'true') {
        return;
    }

    root.dataset.navInitialized = 'true';

    const coverStage = root.querySelector('[data-stage="cover"]');
    const letterStage = root.querySelector('[data-stage="letter"]');
    const endingStage = root.querySelector('[data-stage="ending"]');
    const envelope = root.querySelector('[data-envelope]');
    const openTriggers = root.querySelectorAll('[data-open-letter]');

    if (!coverStage || !letterStage) {
        return;
    }

    const sceneItems = Array.from(letterStage.querySelectorAll('[data-scene-index]'));
    const totalScenes = sceneItems.length;
    const prevButton = letterStage.querySelector('[data-scene-prev]');
    const nextButton = letterStage.querySelector('[data-scene-next]');
    const nextButtonText = letterStage.querySelector('[data-scene-next-text]');
    const counterEl = letterStage.querySelector('[data-scene-counter]');
    const progressBarEl = letterStage.querySelector('[data-scene-progressbar]');
    const progressFillEl = letterStage.querySelector('[data-scene-progress-fill]');
    const endingPrevButton = endingStage ? endingStage.querySelector('[data-ending-prev]') : null;

    const prefersReducedMotion = () =>
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const formatNumber = (num) => String(num).padStart(2, '0');

    let currentSceneIndex = 0;
    let isTransitioning = false;

    const setOpenTriggersDisabled = (disabled) => {
        openTriggers.forEach((trigger) => {
            trigger.disabled = disabled;
            trigger.setAttribute('aria-disabled', String(disabled));
        });
    };

    const setSceneButtonsLocked = (locked) => {
        if (nextButton) {
            nextButton.disabled = locked;
            nextButton.setAttribute('aria-disabled', String(locked));
        }

        if (prevButton) {
            const shouldDisable = locked || currentSceneIndex === 0;
            prevButton.disabled = shouldDisable;
            prevButton.setAttribute('aria-disabled', String(shouldDisable));
        }
    };

    const syncSceneUI = (index) => {
        const displayIndex = index + 1;
        const safeTotal = Math.max(totalScenes, 1);
        const progressPercent = (displayIndex / safeTotal) * 100;

        if (counterEl) {
            counterEl.textContent = `${formatNumber(displayIndex)} / ${formatNumber(safeTotal)}`;
        }

        if (progressBarEl) {
            progressBarEl.setAttribute('aria-valuenow', String(displayIndex));
        }

        if (progressFillEl) {
            progressFillEl.style.width = `${progressPercent}%`;
        }

        if (prevButton) {
            const isFirst = index === 0;
            prevButton.classList.toggle('invisible', isFirst);
            prevButton.classList.toggle('pointer-events-none', isFirst);
            prevButton.setAttribute('aria-hidden', String(isFirst));
            prevButton.disabled = isFirst;
        }

        if (nextButton && nextButtonText) {
            const isLast = index >= totalScenes - 1;
            const nextLabel = nextButton.dataset.nextLabel || 'Lanjut membaca';
            const endingLabel = nextButton.dataset.endingLabel || 'Untuk bagian terakhir...';
            nextButtonText.textContent = isLast ? endingLabel : nextLabel;
        }
    };

    const scrollSoftlyToTop = () => {
        if (window.scrollY > 24) {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
            });
        }
    };

    const switchStage = (fromStage, toStage, nextStageName, onComplete) => {
        const fadeOutDuration = prefersReducedMotion() ? 120 : 620;

        fromStage.classList.remove('is-active');
        fromStage.classList.add('is-leaving');

        window.setTimeout(() => {
            fromStage.classList.add('hidden');
            fromStage.setAttribute('aria-hidden', 'true');
            fromStage.classList.remove('is-leaving');

            toStage.classList.remove('hidden', 'is-leaving');
            toStage.classList.add('is-entering');
            toStage.setAttribute('aria-hidden', 'false');

            // Paksa reflow sebelum transisi fade-in agar animasi berjalan konsisten.
            void toStage.offsetWidth;

            toStage.classList.remove('is-entering');
            toStage.classList.add('is-active');

            root.dataset.currentStage = nextStageName;
            scrollSoftlyToTop();

            if (typeof onComplete === 'function') {
                onComplete();
            }

            toStage.focus({ preventScroll: true });
        }, fadeOutDuration);
    };

    const openLetter = () => {
        if (isTransitioning || root.dataset.currentStage !== 'cover') {
            return;
        }

        isTransitioning = true;
        setOpenTriggersDisabled(true);

        // Emit langsung di dalam call stack klik user agar audio di Tahap 4 tidak diblokir browser.
        window.dispatchEvent(new CustomEvent('letter:opened'));

        const reduced = prefersReducedMotion();
        const envelopeDuration = reduced ? 120 : 1150;

        if (envelope) {
            envelope.classList.add('is-opening');
        }

        window.setTimeout(() => {
            syncSceneUI(currentSceneIndex);

            switchStage(coverStage, letterStage, 'letter', () => {
                isTransitioning = false;
                setSceneButtonsLocked(false);

                window.dispatchEvent(
                    new CustomEvent('letter:scene-change', {
                        detail: { index: currentSceneIndex, total: totalScenes },
                    })
                );
            });
        }, envelopeDuration);
    };

    const goToScene = (targetIndex) => {
        if (
            isTransitioning ||
            root.dataset.currentStage !== 'letter' ||
            targetIndex < 0 ||
            targetIndex >= totalScenes ||
            targetIndex === currentSceneIndex
        ) {
            return;
        }

        isTransitioning = true;
        setSceneButtonsLocked(true);

        const currentEl = sceneItems[currentSceneIndex];
        const nextEl = sceneItems[targetIndex];
        const fadeDuration = prefersReducedMotion() ? 100 : 460;

        currentEl.classList.remove('is-scene-active');
        currentEl.classList.add('is-scene-leaving');

        window.setTimeout(() => {
            currentEl.classList.add('hidden');
            currentEl.classList.remove('is-scene-leaving');
            currentEl.setAttribute('aria-hidden', 'true');

            nextEl.classList.remove('hidden', 'is-scene-leaving');
            nextEl.classList.add('is-scene-entering');
            nextEl.setAttribute('aria-hidden', 'false');

            void nextEl.offsetWidth;

            nextEl.classList.remove('is-scene-entering');
            nextEl.classList.add('is-scene-active');

            currentSceneIndex = targetIndex;
            syncSceneUI(currentSceneIndex);
            scrollSoftlyToTop();

            window.dispatchEvent(
                new CustomEvent('letter:scene-change', {
                    detail: { index: currentSceneIndex, total: totalScenes },
                })
            );

            // Beri jeda singkat sebelum tombol aktif lagi untuk mencegah klik ganda.
            window.setTimeout(() => {
                isTransitioning = false;
                setSceneButtonsLocked(false);
            }, prefersReducedMotion() ? 60 : 220);
        }, fadeDuration);
    };

    const enterEnding = () => {
        if (isTransitioning || !endingStage || root.dataset.currentStage !== 'letter') {
            return;
        }

        isTransitioning = true;
        setSceneButtonsLocked(true);

        switchStage(letterStage, endingStage, 'ending', () => {
            isTransitioning = false;
            window.dispatchEvent(new CustomEvent('letter:ending-entered'));
        });
    };

    const returnFromEnding = () => {
        if (isTransitioning || !endingStage || root.dataset.currentStage !== 'ending') {
            return;
        }

        isTransitioning = true;

        switchStage(endingStage, letterStage, 'letter', () => {
            syncSceneUI(currentSceneIndex);
            isTransitioning = false;
            setSceneButtonsLocked(false);
            window.dispatchEvent(new CustomEvent('letter:ending-left'));
        });
    };

    openTriggers.forEach((trigger) => {
        trigger.addEventListener('click', openLetter);
    });

    if (prevButton) {
        prevButton.addEventListener('click', () => {
            goToScene(currentSceneIndex - 1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', () => {
            if (currentSceneIndex >= totalScenes - 1) {
                enterEnding();
                return;
            }

            goToScene(currentSceneIndex + 1);
        });
    }

    if (endingPrevButton) {
        endingPrevButton.addEventListener('click', returnFromEnding);
    }

    syncSceneUI(currentSceneIndex);
}
