/**
 * Gentle Letter Typewriter Controller
 * Mengetik seluruh isi surat karakter demi karakter dengan jeda natural,
 * menjaga format paragraf & italic, mendukung prefers-reduced-motion,
 * dan auto-scroll lembut tanpa pernah mengganggu scroll manual pembaca.
 */

const buildParagraphClasses = (style) => {
    switch (style) {
        case 'opening':
            return 'text-[1.35rem] sm:text-[1.52rem] text-espresso font-normal tracking-tight';
        case 'italic':
            return 'italic text-espresso/90';
        case 'quote':
            return 'italic text-espresso py-1 pl-4 sm:pl-5 border-l-[1.5px] border-rose/65';
        case 'signature':
            return 'pt-7 sm:pt-9 text-right italic text-espresso/85 text-[1.18rem] sm:text-[1.3rem]';
        default:
            return '';
    }
};

export function createTypewriter(container, payload, options = {}) {
    const paragraphs = Array.isArray(payload?.paragraphs) ? payload.paragraphs : [];
    const signature = typeof payload?.signature === 'string' ? payload.signature : '';
    const settings = payload?.typewriter || {};

    const startDelayMs = Math.max(0, Number(settings.start_delay_ms) || 2500);
    const charDelayMs = Number(settings.char_delay_ms) || 80;
    const openingPauseMs = Number(settings.opening_pause_ms) || 4000;
    const commaPauseMs = Number(settings.comma_pause_ms) || 600;
    const periodPauseMs = Number(settings.period_pause_ms) || 1200;
    const questionPauseMs = Number(settings.question_pause_ms) || 1500;
    const exclamationPauseMs = Number(settings.exclamation_pause_ms) || 1200;
    const paragraphPauseMs = Number(settings.paragraph_pause_ms) || 2000;
    const signaturePauseMs = Number(settings.signature_pause_ms) || 2200;

    const reducedMotion =
        typeof options.reducedMotion === 'boolean'
            ? options.reducedMotion
            : Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    const blocks = paragraphs.map((item) => ({
        text: String(item?.text ?? ''),
        style: item?.style || 'body',
    }));

    if (signature) {
        blocks.push({
            text: signature,
            style: 'signature',
        });
    }

    let hasStarted = false;
    let isCancelled = false;
    let timerId = null;
    let userDetachedScroll = false;
    let lastAutoScrollAt = 0;

    const isNearBottom = () => {
        const doc = document.documentElement;
        const distanceToBottom = doc.scrollHeight - (window.scrollY + window.innerHeight);
        return distanceToBottom <= 95;
    };

    const handleUserScrollIntent = () => {
        if (!hasStarted) {
            return;
        }
        userDetachedScroll = !isNearBottom();
    };

    const attachScrollListeners = () => {
        window.addEventListener('wheel', handleUserScrollIntent, { passive: true });
        window.addEventListener('touchmove', handleUserScrollIntent, { passive: true });
        window.addEventListener('scroll', handleUserScrollIntent, { passive: true });
    };

    const detachScrollListeners = () => {
        window.removeEventListener('wheel', handleUserScrollIntent);
        window.removeEventListener('touchmove', handleUserScrollIntent);
        window.removeEventListener('scroll', handleUserScrollIntent);
    };

    const scrollFollowSoftly = (anchorEl) => {
        if (userDetachedScroll || !anchorEl || typeof anchorEl.getBoundingClientRect !== 'function') {
            return;
        }

        const now = Date.now();
        if (now - lastAutoScrollAt < 180) {
            return;
        }

        const rect = anchorEl.getBoundingClientRect();
        const comfortLine = window.innerHeight * 0.74;

        if (rect.bottom > comfortLine) {
            lastAutoScrollAt = now;
            const delta = Math.min(110, Math.round(rect.bottom - comfortLine + 24));
            window.scrollBy({
                top: delta,
                behavior: 'smooth',
            });
        }
    };

    const computeCharDelay = (chars, index) => {
        const current = chars[index];
        const next = chars[index + 1];

        // Pada karakter terakhir paragraf, jeda antarparagraf / jeda pembukaan yang akan mengambil alih
        // agar tidak terjadi penumpukan jeda ganda.
        if (index === chars.length - 1) {
            return charDelayMs;
        }

        if (current === ',') {
            return commaPauseMs;
        }

        if (current === '?') {
            // Jika tanda tanya diikuti titik elipsis (seperti "?..."), lanjutkan lembut ke elipsis.
            if (next === '.') {
                return 220;
            }
            return questionPauseMs;
        }

        if (current === '!') {
            return exclamationPauseMs;
        }

        if (current === '.') {
            // Pada elipsis (...), beri ritme titik demi titik yang halus.
            if (next === '.') {
                return 240;
            }
            return periodPauseMs;
        }

        return charDelayMs;
    };

    const markFinished = () => {
        if (typeof options.onComplete === 'function') {
            options.onComplete();
        }
    };

    const renderImmediately = () => {
        container.innerHTML = '';
        blocks.forEach((block) => {
            const p = document.createElement('p');
            const cls = buildParagraphClasses(block.style);
            if (cls) {
                p.className = cls;
            }
            p.textContent = block.text;
            container.appendChild(p);
        });
        markFinished();
    };

    const start = () => {
        if (hasStarted || !container) {
            return;
        }
        hasStarted = true;

        if (reducedMotion || blocks.length === 0) {
            renderImmediately();
            return;
        }

        container.innerHTML = '';
        attachScrollListeners();

        const caret = document.createElement('span');
        caret.className = 'typing-caret';
        caret.setAttribute('aria-hidden', 'true');

        let blockIndex = 0;
        let charIndex = 0;
        let currentChars = [];
        let currentTextNode = null;
        let currentP = null;

        const beginNextBlock = () => {
            if (isCancelled) {
                return;
            }

            if (blockIndex >= blocks.length) {
                caret.remove();
                detachScrollListeners();
                markFinished();
                return;
            }

            const block = blocks[blockIndex];
            currentP = document.createElement('p');
            const cls = buildParagraphClasses(block.style);
            if (cls) {
                currentP.className = cls;
            }

            currentTextNode = document.createTextNode('');
            currentP.appendChild(currentTextNode);
            currentP.appendChild(caret);
            container.appendChild(currentP);

            // Array.from menjaga karakter Unicode/emoji (seperti 🤍) agar tidak terpotong.
            currentChars = Array.from(block.text);
            charIndex = 0;

            scrollFollowSoftly(caret);
            stepChar();
        };

        const stepChar = () => {
            if (isCancelled) {
                return;
            }

            if (charIndex >= currentChars.length) {
                const finishedBlock = blocks[blockIndex];
                blockIndex += 1;
                const nextBlock = blocks[blockIndex];

                let pauseMs = paragraphPauseMs;
                if (finishedBlock && finishedBlock.style === 'opening') {
                    pauseMs = openingPauseMs;
                } else if (nextBlock && nextBlock.style === 'signature') {
                    pauseMs = signaturePauseMs;
                }

                timerId = window.setTimeout(beginNextBlock, pauseMs);
                return;
            }

            const ch = currentChars[charIndex];
            currentTextNode.nodeValue += ch;
            const delay = computeCharDelay(currentChars, charIndex);
            charIndex += 1;

            scrollFollowSoftly(caret);
            timerId = window.setTimeout(stepChar, delay);
        };

        if (startDelayMs > 0) {
            timerId = window.setTimeout(beginNextBlock, startDelayMs);
        } else {
            beginNextBlock();
        }
    };

    const destroy = () => {
        isCancelled = true;
        if (timerId !== null) {
            window.clearTimeout(timerId);
            timerId = null;
        }
        detachScrollListeners();
    };

    return { start, destroy };
}

export function initLetterTypewriter() {
    const root = document.getElementById('letter-experience');
    if (!root || root.dataset.typewriterInitialized === 'true') {
        return;
    }

    root.dataset.typewriterInitialized = 'true';

    const outputEl = root.querySelector('[data-typewriter-output]');
    if (!outputEl) {
        return;
    }

    let payload = {};
    try {
        payload = JSON.parse(root.dataset.letterContent || '{}');
    } catch {
        payload = {};
    }

    const letterStage = root.querySelector('[data-stage="letter"]');

    const typewriter = createTypewriter(outputEl, payload, {
        onComplete: () => {
            if (letterStage) {
                letterStage.classList.add('is-letter-finished');
            }
        },
    });

    window.addEventListener('letter:ready', () => {
        typewriter.start();
    });
}
