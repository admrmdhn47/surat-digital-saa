/**
 * Centralized Dual-Audio Manager
 * Mengelola Musik 1 (latar membaca) dan Musik 2 (lagu penutup) dengan
 * fade-in/fade-out halus, proteksi tumpang tindih, dan penanganan error aman.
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
    const onStateChange = typeof options.onStateChange === 'function' ? options.onStateChange : () => {};

    const fadeDurationMs = Math.max(200, Number(config?.fadeDurationMs) || 1800);
    const softPauseFadeMs = 320;
    const fadeStepMs = 30;

    const volumes = {
        letter: clampVolume(config?.letter?.volume ?? 0.3),
        ending: clampVolume(config?.ending?.volume ?? 0.65),
    };

    const tracks = {
        letter: null,
        ending: null,
    };

    const activeFades = new Map();

    const state = {
        hasOpened: false,
        activeTrack: 'none',
        isMuted: false,
        playing: {
            letter: false,
            ending: false,
        },
        startedOnce: {
            letter: false,
            ending: false,
        },
        unavailable: {
            letter: false,
            ending: false,
        },
        blocked: {
            letter: false,
            ending: false,
        },
        volumes: { ...volumes },
    };

    const notify = () => {
        onStateChange({
            ...state,
            playing: { ...state.playing },
            startedOnce: { ...state.startedOnce },
            unavailable: { ...state.unavailable },
            blocked: { ...state.blocked },
            volumes: { ...state.volumes },
        });
    };

    const createTrack = (name, src, loop) => {
        if (!src || typeof AudioConstructor !== 'function') {
            state.unavailable[name] = true;
            return null;
        }

        const audio = new AudioConstructor();
        audio.src = src;
        audio.loop = loop;
        audio.preload = 'metadata';
        audio.volume = 0;
        audio.muted = state.isMuted;

        audio.addEventListener('error', () => {
            cancelFade(name);
            state.unavailable[name] = true;
            state.playing[name] = false;
            if (state.activeTrack === name) {
                state.activeTrack = 'none';
            }
            notify();
        });

        audio.addEventListener('ended', () => {
            if (!loop) {
                cancelFade(name);
                state.playing[name] = false;
                if (state.activeTrack === name) {
                    state.activeTrack = 'none';
                }
                notify();
            }
        });

        return audio;
    };

    const cancelFade = (name) => {
        const timerId = activeFades.get(name);
        if (timerId !== undefined) {
            clearInterval(timerId);
            activeFades.delete(name);
        }
    };

    const fadeVolume = (name, targetVolume, durationMs, onComplete) => {
        const audio = tracks[name];
        if (!audio) {
            if (typeof onComplete === 'function') {
                onComplete();
            }
            return;
        }

        cancelFade(name);

        const clampedTarget = clampVolume(targetVolume);
        const startVolume = clampVolume(audio.volume);

        if (durationMs <= 0 || Math.abs(clampedTarget - startVolume) < 0.005) {
            audio.volume = clampedTarget;
            if (typeof onComplete === 'function') {
                onComplete();
            }
            return;
        }

        const totalSteps = Math.max(1, Math.round(durationMs / fadeStepMs));
        let currentStep = 0;

        const timerId = setInterval(() => {
            currentStep += 1;
            const progress = Math.min(1, currentStep / totalSteps);
            // Smooth ease-out curve agar perubahan volume terasa lembut
            const eased = 1 - Math.pow(1 - progress, 2);
            const nextVol = startVolume + (clampedTarget - startVolume) * eased;
            audio.volume = clampVolume(nextVol);

            if (progress >= 1) {
                cancelFade(name);
                audio.volume = clampedTarget;
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            }
        }, fadeStepMs);

        activeFades.set(name, timerId);
    };

    const stopTrackImmediately = (name) => {
        const audio = tracks[name];
        cancelFade(name);
        if (audio) {
            audio.pause();
            audio.volume = 0;
        }
        state.playing[name] = false;
        if (state.activeTrack === name) {
            state.activeTrack = 'none';
        }
    };

    const fadeOutAndPause = (name, durationMs = fadeDurationMs) => {
        const audio = tracks[name];
        if (!audio) {
            return;
        }

        if (audio.paused && !state.playing[name]) {
            cancelFade(name);
            audio.volume = 0;
            return;
        }

        state.playing[name] = false;
        if (state.activeTrack === name) {
            state.activeTrack = 'none';
        }
        notify();

        fadeVolume(name, 0, durationMs, () => {
            audio.pause();
            audio.volume = 0;
            notify();
        });
    };

    const startTrack = async (name, durationMs = fadeDurationMs) => {
        const audio = tracks[name];
        if (!audio || state.unavailable[name]) {
            state.unavailable[name] = true;
            notify();
            return false;
        }

        // Pastikan track lain benar-benar berhenti agar tidak pernah bertumpuk
        const otherTrack = name === 'letter' ? 'ending' : 'letter';
        stopTrackImmediately(otherTrack);

        cancelFade(name);
        audio.muted = state.isMuted;
        audio.volume = 0;

        try {
            const playPromise = audio.play();
            if (playPromise && typeof playPromise.then === 'function') {
                await playPromise;
            }

            state.blocked[name] = false;
            state.playing[name] = true;
            state.startedOnce[name] = true;
            state.activeTrack = name;
            notify();

            fadeVolume(name, state.volumes[name], durationMs);
            return true;
        } catch (error) {
            state.playing[name] = false;
            if (error && error.name === 'NotAllowedError') {
                state.blocked[name] = true;
            } else {
                state.unavailable[name] = true;
            }
            notify();
            return false;
        }
    };

    // Inisialisasi tepat dua elemen audio (tidak pernah dibuat ulang per scene)
    tracks.letter = createTrack('letter', config?.letter?.src, true);
    tracks.ending = createTrack('ending', config?.ending?.src, false);

    return {
        getState: () => ({
            ...state,
            playing: { ...state.playing },
            startedOnce: { ...state.startedOnce },
            unavailable: { ...state.unavailable },
            blocked: { ...state.blocked },
            volumes: { ...state.volumes },
        }),

        handleLetterOpened() {
            if (state.hasOpened) {
                return Promise.resolve(false);
            }
            state.hasOpened = true;
            return startTrack('letter', fadeDurationMs);
        },

        handleSceneChange() {
            // Musik 1 tetap berjalan tanpa restart atau fade tambahan.
        },

        handleEndingEntered() {
            fadeOutAndPause('letter', fadeDurationMs);
        },

        handleEndingLeft() {
            // Jangan otomatis memutar Musik 1 kembali; cukup jeda Musik 2 jika sedang berjalan.
            if (state.playing.ending) {
                fadeOutAndPause('ending', softPauseFadeMs);
            }
        },

        toggleLetter() {
            if (state.unavailable.letter) {
                notify();
                return Promise.resolve(false);
            }
            if (state.playing.letter) {
                fadeOutAndPause('letter', softPauseFadeMs);
                return Promise.resolve(false);
            }
            return startTrack('letter', 650);
        },

        toggleEnding() {
            if (state.unavailable.ending) {
                notify();
                return Promise.resolve(false);
            }
            // Pastikan Musik 1 benar-benar berhenti sebelum Musik 2 mulai.
            stopTrackImmediately('letter');

            if (state.playing.ending) {
                fadeOutAndPause('ending', softPauseFadeMs);
                return Promise.resolve(false);
            }

            const fadeInMs = state.startedOnce.ending ? 650 : fadeDurationMs;
            return startTrack('ending', fadeInMs);
        },

        toggleMute() {
            state.isMuted = !state.isMuted;
            if (tracks.letter) {
                tracks.letter.muted = state.isMuted;
            }
            if (tracks.ending) {
                tracks.ending.muted = state.isMuted;
            }
            notify();
            return state.isMuted;
        },

        setVolume(name, value) {
            if (name !== 'letter' && name !== 'ending') {
                return;
            }

            const clamped = clampVolume(value);
            state.volumes[name] = clamped;

            if (clamped > 0 && state.isMuted) {
                state.isMuted = false;
                if (tracks.letter) tracks.letter.muted = false;
                if (tracks.ending) tracks.ending.muted = false;
            }

            const audio = tracks[name];
            if (audio && state.playing[name]) {
                cancelFade(name);
                audio.volume = clamped;
            }

            notify();
        },

        destroy() {
            cancelFade('letter');
            cancelFade('ending');
            stopTrackImmediately('letter');
            stopTrackImmediately('ending');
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

    // Elemen kontrol Musik 1 (floating pill)
    const musicPill = document.querySelector('[data-music-control]');
    const letterToggleBtn = document.querySelector('[data-audio-toggle]');
    const letterPlayIcon = letterToggleBtn?.querySelector('[data-icon-play]');
    const letterPauseIcon = letterToggleBtn?.querySelector('[data-icon-pause]');
    const letterBars = document.querySelector('[data-audio-bars]');
    const letterMuteBtn = document.querySelector('[data-audio-mute]');
    const letterVolumeInput = document.querySelector('[data-audio-volume]');
    const letterStatusEl = document.querySelector('[data-audio-status]');

    // Elemen kontrol Musik 2 (ending player)
    const endingPlayBtn = document.querySelector('[data-ending-play]');
    const endingPlayIcon = endingPlayBtn?.querySelector('[data-ending-icon-play]');
    const endingPauseIcon = endingPlayBtn?.querySelector('[data-ending-icon-pause]');
    const endingPlayText = endingPlayBtn?.querySelector('[data-ending-play-text]');
    const endingBars = document.querySelector('[data-ending-bars]');
    const endingMuteBtn = document.querySelector('[data-ending-mute]');
    const endingVolumeInput = document.querySelector('[data-ending-volume]');
    const endingStatusEl = document.querySelector('[data-ending-status]');

    const setPillVisible = (visible) => {
        if (!musicPill) {
            return;
        }
        musicPill.classList.toggle('is-pill-visible', visible);
        musicPill.classList.toggle('is-pill-hidden', !visible);
        musicPill.setAttribute('aria-hidden', String(!visible));
        musicPill.inert = !visible;
    };

    const syncMuteButton = (btn, isMuted) => {
        if (!btn) {
            return;
        }
        const volIcon = btn.querySelector('[data-icon-volume]');
        const mutedIcon = btn.querySelector('[data-icon-muted]');
        if (volIcon) volIcon.classList.toggle('hidden', isMuted);
        if (mutedIcon) mutedIcon.classList.toggle('hidden', !isMuted);
        btn.setAttribute('aria-pressed', String(isMuted));
        btn.setAttribute(
            'aria-label',
            isMuted
                ? controlsText.unmute_label || 'Nyalakan suara'
                : controlsText.mute_label || 'Bisukan suara'
        );
    };

    const syncUI = (state) => {
        // Sinkronisasi Musik 1
        const letterPlaying = state.playing.letter;
        if (letterToggleBtn) {
            letterToggleBtn.setAttribute('aria-pressed', String(letterPlaying));
            letterToggleBtn.setAttribute(
                'aria-label',
                letterPlaying
                    ? controlsText.pause_label || 'Jeda musik'
                    : controlsText.play_label || 'Putar musik'
            );
        }
        if (letterPlayIcon) letterPlayIcon.classList.toggle('hidden', letterPlaying);
        if (letterPauseIcon) letterPauseIcon.classList.toggle('hidden', !letterPlaying);
        if (letterBars) letterBars.classList.toggle('is-playing', letterPlaying && !state.isMuted && state.volumes.letter > 0);
        syncMuteButton(letterMuteBtn, state.isMuted);

        if (letterVolumeInput) {
            const pct = Math.round(state.volumes.letter * 100);
            if (Number(letterVolumeInput.value) !== pct) {
                letterVolumeInput.value = String(pct);
            }
        }

        if (letterStatusEl) {
            let statusMsg = letterPlaying
                ? controlsText.playing_text || 'Musik diputar'
                : controlsText.paused_text || 'Musik dijeda';
            let showVisibly = false;

            if (state.unavailable.letter) {
                statusMsg = controlsText.unavailable_text || 'File audio belum tersedia';
                showVisibly = true;
            } else if (state.blocked.letter) {
                statusMsg = controlsText.blocked_text || 'Ketuk untuk memutar musik';
                showVisibly = true;
            }

            letterStatusEl.textContent = statusMsg;
            letterStatusEl.classList.toggle('sr-only', !showVisibly);
        }

        // Sinkronisasi Musik 2 (Ending)
        const endingPlaying = state.playing.ending;
        if (endingPlayBtn) {
            endingPlayBtn.setAttribute('aria-pressed', String(endingPlaying));
            const btnLabel = endingPlaying
                ? controlsText.ending_pause_text || 'Jeda lagu'
                : state.startedOnce.ending
                  ? controlsText.ending_resume_text || 'Lanjutkan lagu'
                  : controlsText.ending_play_text || 'Putar lagu';

            endingPlayBtn.setAttribute('aria-label', btnLabel);
            if (endingPlayText) {
                endingPlayText.textContent = btnLabel;
            }
        }
        if (endingPlayIcon) endingPlayIcon.classList.toggle('hidden', endingPlaying);
        if (endingPauseIcon) endingPauseIcon.classList.toggle('hidden', !endingPlaying);
        if (endingBars) endingBars.classList.toggle('is-playing', endingPlaying && !state.isMuted && state.volumes.ending > 0);
        syncMuteButton(endingMuteBtn, state.isMuted);

        if (endingVolumeInput) {
            const pct = Math.round(state.volumes.ending * 100);
            if (Number(endingVolumeInput.value) !== pct) {
                endingVolumeInput.value = String(pct);
            }
        }

        if (endingStatusEl) {
            if (state.unavailable.ending) {
                endingStatusEl.textContent = controlsText.unavailable_text || 'File audio belum tersedia';
            } else if (state.blocked.ending) {
                endingStatusEl.textContent = controlsText.blocked_text || 'Ketuk untuk memutar musik';
            } else if (endingPlaying) {
                endingStatusEl.textContent = controlsText.playing_text || 'Musik diputar';
            } else if (state.startedOnce.ending) {
                endingStatusEl.textContent = controlsText.paused_text || 'Musik dijeda';
            } else {
                endingStatusEl.textContent = '';
            }
        }
    };

    const manager = createAudioManager(config, { onStateChange: syncUI });

    // Integrasi event dari navigation.js
    window.addEventListener('letter:opened', () => {
        setPillVisible(true);
        manager.handleLetterOpened();
    });

    window.addEventListener('letter:scene-change', () => {
        manager.handleSceneChange();
    });

    window.addEventListener('letter:ending-entered', () => {
        setPillVisible(false);
        manager.handleEndingEntered();
    });

    window.addEventListener('letter:ending-left', () => {
        manager.handleEndingLeft();
        setPillVisible(true);
    });

    // Kontrol Musik 1
    if (letterToggleBtn) {
        letterToggleBtn.addEventListener('click', () => {
            manager.toggleLetter();
        });
    }

    if (letterMuteBtn) {
        letterMuteBtn.addEventListener('click', () => {
            manager.toggleMute();
        });
    }

    if (letterVolumeInput) {
        letterVolumeInput.addEventListener('input', (event) => {
            const target = event.currentTarget;
            manager.setVolume('letter', Number(target.value) / 100);
        });
    }

    // Kontrol Musik 2 (Ending)
    if (endingPlayBtn) {
        endingPlayBtn.addEventListener('click', async () => {
            const started = await manager.toggleEnding();
            if (started) {
                window.dispatchEvent(new CustomEvent('letter:ending-song-started'));
            }
        });
    }

    if (endingMuteBtn) {
        endingMuteBtn.addEventListener('click', () => {
            manager.toggleMute();
        });
    }

    if (endingVolumeInput) {
        endingVolumeInput.addEventListener('input', (event) => {
            const target = event.currentTarget;
            manager.setVolume('ending', Number(target.value) / 100);
        });
    }

    syncUI(manager.getState());
}
