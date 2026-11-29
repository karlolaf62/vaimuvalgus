// Avaliku laululehe tööriistad (kirjeldus: doc/planning/lyrics-editor.md punkt 5):
// akordide peitmine, transponeerimine, kirja suurus, refrään täielikult, automaatne kerimine,
// täisekraan / esitlusrežiim (koos ekraani põlema hoidmisega), tume taust, printimine.

import { prefersFlats, transposeChord, transposeKey } from './chords-core.js';

const song = document.getElementById('song');

if (song) {
    initSong(song);
}

function initSong(song) {
    const songId = song.dataset.songId;
    const originalKey = song.dataset.key || '';
    const lyrics = song.querySelector('[data-lyrics]');
    const chordLabels = Array.from(lyrics.querySelectorAll('.c[data-chord]'));

    // Algsed akordid meelde (transponeerimine arvutab alati algsest)
    chordLabels.forEach((label) => {
        label.dataset.original = label.dataset.chord;
    });

    /* --- Seadete meelespidamine (brauseri localStorage; võib puududa) ---- */

    const storage = {
        get(key, fallback) {
            try {
                const value = window.localStorage.getItem('vv.' + key);

                return value === null ? fallback : JSON.parse(value);
            } catch {
                return fallback;
            }
        },
        set(key, value) {
            try {
                window.localStorage.setItem('vv.' + key, JSON.stringify(value));
            } catch {
                // Privaatne režiim vms: seade kehtib ainult selle lehe avamise ajal
            }
        },
    };

    const buttons = (action) => song.querySelectorAll(`[data-action="${action}"]`);
    const setPressed = (action, pressed) => buttons(action).forEach((button) => {
        button.setAttribute('aria-pressed', String(pressed));
        button.classList.toggle('active', pressed);
    });

    const state = {
        chords: storage.get('chords', true),
        fullChorus: storage.get('fullChorus', false),
        twoColumns: storage.get('twoColumns', null),
        dark: storage.get('dark', false),
        fontStep: storage.get('fontStep', 2),
        transpose: 0,
        speed: Number(song.dataset.scrollSpeed) || storage.get('speed', 3),
        scrolling: false,
        presentation: false,
    };

    /* --- Akordid --------------------------------------------------------- */

    const applyChords = () => {
        song.classList.toggle('chords-hidden', !state.chords);
        setPressed('chords', state.chords);
    };

    /* --- Refrään täielikult ---------------------------------------------- */

    const applyFullChorus = () => {
        // Esitlusrežiimis on refrään alati täielikult, et ei peaks tagasi kerima
        const full = state.fullChorus || state.presentation;
        song.classList.toggle('full-chorus', full);
        setPressed('full-chorus', full);
    };

    /* --- Transponeerimine ------------------------------------------------ */

    // Nihe URL-ist (?t=2) jagamiseks, muidu viimati kasutatud selle laulu jaoks
    const urlShift = Number(new URLSearchParams(window.location.search).get('t'));
    state.transpose = Number.isInteger(urlShift) && urlShift !== 0
        ? urlShift
        : storage.get('t.' + songId, 0);

    const applyTranspose = () => {
        state.transpose = ((state.transpose % 12) + 12 + 6) % 12 - 6; // vahemik −6…+5
        const flats = prefersFlats(originalKey, state.transpose);

        chordLabels.forEach((label) => {
            const chord = transposeChord(label.dataset.original, state.transpose, flats);
            label.dataset.chord = chord;
            label.textContent = chord;
        });

        const shiftText = state.transpose > 0 ? '+' + state.transpose : String(state.transpose);
        song.querySelectorAll('[data-transpose-label]').forEach((label) => {
            label.textContent = originalKey
                ? transposeKey(originalKey, state.transpose, flats) + (state.transpose ? ` (${shiftText})` : '')
                : shiftText;
        });
        song.querySelectorAll('[data-key-label]').forEach((label) => {
            label.textContent = transposeKey(originalKey, state.transpose, flats);
        });

        storage.set('t.' + songId, state.transpose);

        // URL-is olev nihe uuendatakse, et lehe aadressi saaks jagada
        const url = new URL(window.location.href);

        if (state.transpose) {
            url.searchParams.set('t', state.transpose);
        } else {
            url.searchParams.delete('t');
        }

        window.history.replaceState(null, '', url);
    };

    /* --- Kirja suurus ---------------------------------------------------- */

    const FONT_SCALES = [0.8, 0.9, 1, 1.15, 1.3, 1.5, 1.75, 2, 2.4];

    const applyFont = () => {
        state.fontStep = Math.min(Math.max(state.fontStep, 0), FONT_SCALES.length - 1);
        song.style.setProperty('--song-scale', FONT_SCALES[state.fontStep]);
        storage.set('fontStep', state.fontStep);
    };

    /* --- Kaks veergu prindil (vaikimisi pikkade laulude puhul) ------------ */

    const lineCount = lyrics.querySelectorAll('p').length;

    const applyTwoColumns = () => {
        const on = state.twoColumns ?? lineCount > 40;
        song.classList.toggle('print-two-columns', on);
        setPressed('two-columns', on);
    };

    /* --- Tume taust (Bootstrapi tume teema) ------------------------------- */

    const applyTheme = () => {
        document.documentElement.setAttribute('data-bs-theme', state.dark ? 'dark' : 'light');
        setPressed('theme', state.dark);
    };

    /* --- Automaatne kerimine --------------------------------------------- */

    let lastFrame = null;
    let carry = 0;
    let pausedUntil = 0;

    // Kiirus 1–10 → pikslit sekundis (kirja suurusega võrdeline)
    const pixelsPerSecond = () => (6 + state.speed * 9) * FONT_SCALES[state.fontStep];

    const scrollStep = (time) => {
        if (!state.scrolling) {
            return;
        }

        if (lastFrame !== null && time > pausedUntil) {
            carry += ((time - lastFrame) / 1000) * pixelsPerSecond();
            const pixels = Math.floor(carry);

            if (pixels > 0) {
                carry -= pixels;
                window.scrollBy(0, pixels);
            }

            // Lõppu jõudes kerimine peatub
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
                setScrolling(false);

                return;
            }
        }

        lastFrame = time;
        window.requestAnimationFrame(scrollStep);
    };

    const setScrolling = (on) => {
        state.scrolling = on;
        lastFrame = null;
        carry = 0;
        buttons('scroll-toggle').forEach((button) => {
            button.textContent = on ? '⏸ Peata' : '▶ Keri';
            button.classList.toggle('active', on);
        });

        if (on) {
            window.requestAnimationFrame(scrollStep);
        }
    };

    const applySpeed = () => {
        state.speed = Math.min(Math.max(state.speed, 1), 10);
        song.querySelectorAll('[data-scroll-label]').forEach((label) => {
            label.textContent = state.speed;
        });
        storage.set('speed', state.speed);
    };

    // Käsitsi kerimine peatab automaatkerimise ajutiselt (2 s)
    ['wheel', 'touchmove'].forEach((type) => window.addEventListener(type, () => {
        if (state.scrolling) {
            pausedUntil = performance.now() + 2000;
        }
    }, { passive: true }));

    // Puudutus sõnadel peatab ja jätkab kerimise
    lyrics.addEventListener('click', () => {
        if (state.scrolling || state.presentation) {
            setScrolling(!state.scrolling);
        }
    });

    /* --- Täisekraan / esitlusrežiim -------------------------------------- */

    let wakeLock = null;

    // Ekraan jääb põlema (kui brauser toetab Screen Wake Lock API-t)
    const requestWakeLock = async () => {
        try {
            wakeLock = await navigator.wakeLock?.request('screen');
        } catch {
            wakeLock = null;
        }
    };

    const setPresentation = async (on) => {
        state.presentation = on;
        document.body.classList.toggle('presentation', on);
        setPressed('presentation', on);
        applyFullChorus();

        if (on) {
            // Päris täisekraan, kus võimalik; iPhone'i Safaris jääb ainult esitlusrežiim (menüüd peidetud)
            if (document.fullscreenEnabled && !document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {});
            }

            requestWakeLock();
            song.scrollIntoView();
        } else {
            if (document.fullscreenElement) {
                document.exitFullscreen().catch(() => {});
            }

            wakeLock?.release().catch(() => {});
            wakeLock = null;
            setScrolling(false);
        }
    };

    // Brauseri täisekraanist väljumine (Esc) lõpetab ka esitlusrežiimi
    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement && state.presentation) {
            setPresentation(false);
        }
    });

    // Wake lock vabastatakse, kui vahekaart peidetakse; taastatakse tagasi tulles
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible' && state.presentation) {
            requestWakeLock();
        }
    });

    /* --- Nupud ----------------------------------------------------------- */

    const actions = {
        chords: () => { state.chords = !state.chords; storage.set('chords', state.chords); applyChords(); },
        'full-chorus': () => { state.fullChorus = !state.fullChorus; storage.set('fullChorus', state.fullChorus); applyFullChorus(); },
        'transpose-up': () => { state.transpose++; applyTranspose(); },
        'transpose-down': () => { state.transpose--; applyTranspose(); },
        'transpose-reset': () => { state.transpose = 0; applyTranspose(); },
        'font-up': () => { state.fontStep++; applyFont(); },
        'font-down': () => { state.fontStep--; applyFont(); },
        'scroll-toggle': () => setScrolling(!state.scrolling),
        'scroll-faster': () => { state.speed++; applySpeed(); },
        'scroll-slower': () => { state.speed--; applySpeed(); },
        presentation: () => setPresentation(!state.presentation),
        'two-columns': () => { state.twoColumns = !(state.twoColumns ?? lineCount > 40); storage.set('twoColumns', state.twoColumns); applyTwoColumns(); },
        theme: () => { state.dark = !state.dark; storage.set('dark', state.dark); applyTheme(); },
        print: () => window.print(),
    };

    song.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');

        if (button && actions[button.dataset.action]) {
            event.stopPropagation();
            actions[button.dataset.action]();
        }
    });

    /* --- Klaviatuur ja pedaal ------------------------------------------- */

    document.addEventListener('keydown', (event) => {
        if (event.target.closest('input, textarea, select, [contenteditable]') || event.ctrlKey || event.metaKey || event.altKey) {
            return;
        }

        if (event.key === ' ') {
            event.preventDefault();
            setScrolling(!state.scrolling);
        } else if (event.key === 'ArrowUp' && state.scrolling) {
            event.preventDefault();
            actions['scroll-faster']();
        } else if (event.key === 'ArrowDown' && state.scrolling) {
            event.preventDefault();
            actions['scroll-slower']();
        } else if (event.key === 'Escape' && state.presentation) {
            setPresentation(false);
        }
        // PageUp/PageDown (Bluetooth-pedaalid) kerivad brauseri tavapärasel viisil
    });

    /* --- Algseis --------------------------------------------------------- */

    applyChords();
    applyFullChorus();
    applyTranspose();
    applyFont();
    applyTwoColumns();
    applyTheme();
    applySpeed();
}
