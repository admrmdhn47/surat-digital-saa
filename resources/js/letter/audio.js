/**
 * Single-Track Gentle Audio Manager
 * Mengelola tepat satu instance Audio (letter-music.mp3) dengan fade-in 2–4 detik,
 * kontrol minimal Play/Pause & Mute/Unmute, serta penanganan error aman.
 */

const clampVolume = (value) => {
    const num = Number(value);
    if (Number.isNaN(num)) {
        return 0;
    }
    return Math.min(1, Math.max(0, num));
};

export function createAudioManager(config, options = {}) {
    const AudioConstructor = options.AudioConstructor || window.Audio;
    const onStateChange = typeof options.onStateChange === 'function' ? options.onStateChange : () => { };

    const fadeInMs = Math.max(500, Number(config?.fadeInMs) || 3000);
    const softToggleFadeMs = 360;
    const fadeStepMs = 30;
    const targetVolume = clampVolume(config?.letter?.volume ?? 0.28);

    let audio = null;
    let fadeTimerId = null;

    const state = {
        hasOpened: false,
        isPlaying: false,
        isMuted: false,
        unavailable: false,
        blocked: false,
        volume: targetVolume,
    };

    const notify = () => {
        onStateChange({ ...state });
    };

    const cancelFade = () => {
        if (fadeTimerId !== null) {
            clearInterval(fadeTimerId);
            fadeTimerId = null;
        }
    };

    const fadeVolume = (toVolume, durationMs, onComplete) => {
        if (!audio) {
            if (typeof onComplete === 'function') {
                onComplete();
            }
            return;
        }

        cancelFade();

        const clampedTarget = clampVolume(toVolume);
        const startVolume = clampVolume(audio.volume);

        if (durationMs <= 0 || Math.abs(clampedTarget - startVolume) < 0.004) {
            audio.volume = clampedTarget;
            if (typeof onComplete === 'function') {
                onComplete();
            }
            return;
        }

        const totalSteps = Math.max(1, Math.round(durationMs / fadeStepMs));
        let currentStep = 0;

        fadeTimerId = setInterval(() => {
            currentStep += 1;
            const progress = Math.min(1, currentStep / totalSteps);
            const eased = 1 - Math.pow(1 - progress, 2);
            audio.volume = clampVolume(startVolume + (clampedTarget - startVolume) * eased);

            if (progress >= 1) {
                cancelFade();
                audio.volume = clampedTarget;
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            }
        }, fadeStepMs);
    };

    // Inisialisasi tepat satu instance Audio (tidak pernah dibuat ulang)
    const src = config?.letter?.src;
    if (src && typeof AudioConstructor === 'function') {
        audio = new AudioConstructor();
        audio.src = src;
        audio.loop = true;
        audio.preload = 'metadata';
        audio.volume = 0;
        audio.muted = false;

        audio.addEventListener('error', () => {
            cancelFade();
            state.unavailable = true;
            state.isPlaying = false;
            notify();
        });
    } else {
        state.unavailable = true;
    }

    const startPlayback = async (durationMs) => {
        if (!audio || state.unavailable) {
            state.unavailable = true;
            notify();
            return false;
        }

        cancelFade();
        audio.muted = state.isMuted;
        audio.volume = 0;

        try {
            const playPromise = audio.play();
            if (playPromise && typeof playPromise.then === 'function') {
                await playPromise;
            }

            state.blocked = false;
            state.isPlaying = true;
            notify();

            fadeVolume(state.volume, durationMs);
            return true;
        } catch (error) {
            state.isPlaying = false;
            if (error && error.name === 'NotAllowedError') {
                state.blocked = true;
            } else {
                state.unavailable = true;
            }
            notify();
            return false;
        }
    };

    const pausePlayback = () => {
        if (!audio) {
            return;
        }

        state.isPlaying = false;
        notify();

        fadeVolume(0, softToggleFadeMs, () => {
            audio.pause();
            audio.volume = 0;
            notify();
        });
    };

    return {
        getState: () => ({ ...state }),

        handleLetterOpened() {
            if (state.hasOpened) {
                return Promise.resolve(false);
            }
            state.hasOpened = true;
            return startPlayback(fadeInMs);
        },

        togglePlay() {
            if (state.unavailable) {
                notify();
                return Promise.resolve(false);
            }
            if (state.isPlaying) {
                pausePlayback();
                return Promise.resolve(false);
            }
            return startPlayback(650);
        },

        toggleMute() {
            state.isMuted = !state.isMuted;
            if (audio) {
                audio.muted = state.isMuted;
            }
            notify();
            return state.isMuted;
        },

        destroy() {
            cancelFade();
            if (audio) {
                audio.pause();
                audio.volume = 0;
            }
            state.isPlaying = false;
        },
    };
}

export function initLetterAudio() {
    const root = document.getElementById('letter-experience');
    if (!root || root.dataset.audioInitialized === 'true') {
        return;
    }

    root.dataset.audioInitialized = 'true';

    let config = {};
    try {
        config = JSON.parse(root.dataset.audioConfig || '{}');
    } catch {
        config = {};
    }

    const controlsText = config.controls || {};

    const musicPill = document.querySelector('[data-music-control]');
    const toggleBtn = document.querySelector('[data-audio-toggle]');
    const playIcon = toggleBtn?.querySelector('[data-icon-play]');
    const pauseIcon = toggleBtn?.querySelector('[data-icon-pause]');
    const muteBtn = document.querySelector('[data-audio-mute]');
    const volIcon = muteBtn?.querySelector('[data-icon-volume]');
    const mutedIcon = muteBtn?.querySelector('[data-icon-muted]');
    const statusEl = document.querySelector('[data-audio-status]');

    const setPillVisible = (visible) => {
        if (!musicPill) {
            return;
        }
        musicPill.classList.toggle('is-pill-visible', visible);
        musicPill.classList.toggle('is-pill-hidden', !visible);
        musicPill.setAttribute('aria-hidden', String(!visible));
        musicPill.inert = !visible;
    };

    const syncUI = (state) => {
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-pressed', String(state.isPlaying));
            toggleBtn.setAttribute(
                'aria-label',
                state.isPlaying
                    ? controlsText.pause_label || 'Jeda musik'
                    : controlsText.play_label || 'Putar musik'
            );
        }
        if (playIcon) playIcon.classList.toggle('hidden', state.isPlaying);
        if (pauseIcon) pauseIcon.classList.toggle('hidden', !state.isPlaying);

        if (muteBtn) {
            muteBtn.setAttribute('aria-pressed', String(state.isMuted));
            muteBtn.setAttribute(
                'aria-label',
                state.isMuted
                    ? controlsText.unmute_label || 'Nyalakan suara'
                    : controlsText.mute_label || 'Bisukan suara'
            );
        }
        if (volIcon) volIcon.classList.toggle('hidden', state.isMuted);
        if (mutedIcon) mutedIcon.classList.toggle('hidden', !state.isMuted);

        if (statusEl) {
            let statusMsg = state.isPlaying
                ? controlsText.playing_text || 'Musik diputar'
                : controlsText.paused_text || 'Musik dijeda';
            let showVisibly = false;

            if (state.unavailable) {
                statusMsg = controlsText.unavailable_text || 'Audio belum tersedia';
                showVisibly = true;
            } else if (state.blocked) {
                statusMsg = controlsText.blocked_text || 'Ketuk untuk memutar musik';
                showVisibly = true;
            }

            statusEl.textContent = statusMsg;
            statusEl.classList.toggle('sr-only', !showVisibly);
        }
    };

    const manager = createAudioManager(config, { onStateChange: syncUI });

    window.addEventListener('letter:opened', () => {
        setPillVisible(true);
        manager.handleLetterOpened();
    });

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            manager.togglePlay();
        });
    }

    if (muteBtn) {
        muteBtn.addEventListener('click', () => {
            manager.toggleMute();
        });
    }

    syncUI(manager.getState());
}
