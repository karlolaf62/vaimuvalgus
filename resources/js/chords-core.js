// Akordide ühised funktsioonid: süntaks, transponeerimine, laulu teksti import.
// Kasutavad nii redaktori plugin (tinymce/chords.js) kui hiljem avalik laululeht.
// Vorming: doc/planning/lyrics-editor.md

// Sama muster on PHP-s: app/Support/Chord.php
export const CHORD_PATTERN = /^[A-G][#b]?[A-Za-z0-9#+()°ø-]{0,12}(?:\/[A-G][#b]?)?$/u;
export const KEY_PATTERN = /^[A-G][#b]?m?$/;

export const SONG_PARTS = ['verse', 'chorus', 'bridge', 'intro', 'outro'];

export function isValidChord(chord) {
    return CHORD_PATTERN.test(chord);
}

export function escapeHtml(text) {
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// Akordi märgend; redaktoris mittemuudetav (contenteditable="false")
export function chordSpanHtml(chord, editable = false) {
    const value = escapeHtml(chord);
    const ce = editable ? ' contenteditable="false"' : '';

    return `<span class="chord" data-chord="${value}"${ce}>${value}</span>`;
}

/* -------------------------------------------------------------------------
 * Transponeerimine
 * ---------------------------------------------------------------------- */

const SHARPS = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
const FLATS = ['C', 'Db', 'D', 'Eb', 'E', 'F', 'Gb', 'G', 'Ab', 'A', 'Bb', 'B'];
const NOTE_INDEX = {
    C: 0, 'B#': 0, 'C#': 1, Db: 1, D: 2, 'D#': 3, Eb: 3, E: 4, Fb: 4, 'E#': 5, F: 5,
    'F#': 6, Gb: 6, G: 7, 'G#': 8, Ab: 8, A: 9, 'A#': 10, Bb: 10, B: 11, Cb: 11,
};

// Helistikud, kus kasutatakse bemolle (ja nende paralleelmollid)
const FLAT_KEYS = ['F', 'Bb', 'Eb', 'Ab', 'Db', 'Gb', 'Dm', 'Gm', 'Cm', 'Fm', 'Bbm', 'Ebm'];

function transposeNote(note, semitones, useFlats) {
    const index = NOTE_INDEX[note];

    if (index === undefined) {
        return note;
    }

    const target = (((index + semitones) % 12) + 12) % 12;

    return (useFlats ? FLATS : SHARPS)[target];
}

// Kas sihthelistikus kasutatakse bemolle; kui helistik pole teada, siis allapoole = bemollid
export function prefersFlats(originalKey, semitones) {
    if (originalKey && KEY_PATTERN.test(originalKey)) {
        return FLAT_KEYS.includes(transposeKey(originalKey, semitones, false))
            || FLAT_KEYS.includes(transposeKey(originalKey, semitones, true));
    }

    return semitones < 0;
}

// Helistiku transponeerimine (nt 'Em' +2 → 'F#m')
export function transposeKey(key, semitones, useFlats) {
    const match = key.match(/^([A-G][#b]?)(m?)$/);

    return match ? transposeNote(match[1], semitones, useFlats) + match[2] : key;
}

// Akordi transponeerimine: muudetakse ainult juurt ja bassi, akordi liik jääb samaks (Bm7#3 → C#m7#3)
export function transposeChord(chord, semitones, useFlats = false) {
    const match = chord.match(/^([A-G][#b]?)([^/]*)(?:\/([A-G][#b]?))?$/);

    if (!match || semitones % 12 === 0) {
        return chord;
    }

    const [, root, suffix, bass] = match;
    let result = transposeNote(root, semitones, useFlats) + suffix;

    if (bass) {
        result += '/' + transposeNote(bass, semitones, useFlats);
    }

    return result;
}

/* -------------------------------------------------------------------------
 * Import: ChordPro ja "akordid rea kohal" → redaktori HTML
 * ---------------------------------------------------------------------- */

// Osa nimetuse rida (üksi real), nt "Refr.", "Refrään:", "Chorus", "Salm 2", "Bridge:"
const LABELS = [
    ['chorus', /^(refrään|refreen|refr|ref|chorus|koor)\s*\d*\s*[.:]?\s*$/i],
    ['verse', /^(salm|verse|stroof)\s*\d*\s*[.:]?\s*$/i],
    ['bridge', /^(bridge|vahemäng|sild)\s*\d*\s*[.:]?\s*$/i],
    ['intro', /^(intro|sissejuhatus|eelmäng)\s*[.:]?\s*$/i],
    ['outro', /^(outro|lõpp|järelmäng|coda)\s*[.:]?\s*$/i],
];

// Osa nimetus koos tekstiga samal real, nt "Refr.: Halleluuja" või "Chorus: ..."
const INLINE_CHORUS = /^(refrään|refreen|refr|ref|chorus)\s*[.:]\s+(.+)$/i;

// Salmi number rea alguses, nt "1. Issand on..." või "2) ..."
const VERSE_NUMBER = /^(\d+)[.)]\s+/;

function matchLabel(line) {
    for (const [part, pattern] of LABELS) {
        if (pattern.test(line)) {
            return { part, rest: '' };
        }
    }

    const inline = line.match(INLINE_CHORUS);

    return inline ? { part: 'chorus', rest: inline[2] } : null;
}

// Akordirida: kõik sõnad on akordid (lubatud ka taktijooned | ja kordused x2)
function isChordLine(line) {
    const tokens = line.trim().split(/\s+/).filter(Boolean);

    if (!tokens.length) {
        return false;
    }

    let chords = 0;

    for (const token of tokens) {
        if (isValidChord(token)) {
            chords++;
        } else if (!/^[|\-–/]+$/.test(token) && !/^\(?x\d+\)?$/i.test(token)) {
            return false;
        }
    }

    return chords > 0;
}

// Akordirea ja tekstirea ühendamine veeru positsiooni järgi
function mergeChordLine(chordLine, lyric, shift = 0) {
    const chords = [];

    for (const match of chordLine.matchAll(/\S+/g)) {
        if (isValidChord(match[0])) {
            chords.push({ column: Math.max(0, match.index - shift), chord: match[0] });
        }
    }

    let html = '';
    let position = 0;

    for (const { column, chord } of chords) {
        if (column >= lyric.length) {
            // Akord pärast teksti lõppu (või ilma tekstita rida)
            html += escapeHtml(lyric.slice(position)) + (html || position < lyric.length ? ' ' : '') + chordSpanHtml(chord, true);
            position = lyric.length;
        } else {
            html += escapeHtml(lyric.slice(position, column)) + chordSpanHtml(chord, true);
            position = column;
        }
    }

    return html + escapeHtml(lyric.slice(position));
}

// ChordPro rida: [Am]sõna → akordi märgend + tekst; vigane [..] jääb tekstiks
function chordProLine(line) {
    return line
        .split(/(\[[^\]]*\])/)
        .map((piece) => {
            const match = piece.match(/^\[([^\]]*)\]$/);

            if (match && isValidChord(match[1].trim())) {
                return chordSpanHtml(match[1].trim(), true);
            }

            return escapeHtml(piece);
        })
        .join('');
}

/**
 * Teisendab kleebitud laulu teksti redaktori HTML-iks.
 *
 * @returns {{ html: string, meta: { title?: string, key?: string, capo?: number } }}
 */
export function parseSongText(text) {
    const meta = {};
    const lines = String(text).replace(/\r\n?/g, '\n').replace(/\t/g, '    ').split('\n');
    const isChordPro = lines.some((line) => /\[[A-G][^\]]*\]/.test(line) || /^\s*\{[^}]+\}\s*$/.test(line));

    const blocks = []; // { type: 'part', part, lines: [] } või { type: 'ref' }
    let current = null;
    let nextPart = 'verse';
    let explicitPart = false; // ChordPro {start_of_chorus} ... {end_of_chorus}

    const close = () => {
        if (current && current.lines.length) {
            blocks.push(current);
        }

        current = null;
    };

    const push = (html) => {
        if (!current) {
            current = { type: 'part', part: nextPart, lines: [] };
            nextPart = 'verse';
        }

        current.lines.push(html);
    };

    const startPart = (part, explicit = false) => {
        close();
        nextPart = part;
        explicitPart = explicit;
    };

    for (let i = 0; i < lines.length; i++) {
        const line = lines[i].trimEnd();
        const trimmed = line.trim();

        // Tühi rida lõpetab osa (v.a ChordPro selgelt märgitud osa sees)
        if (trimmed === '') {
            if (!explicitPart) {
                close();
            }

            continue;
        }

        // ChordPro direktiivid
        if (isChordPro) {
            const directive = trimmed.match(/^\{\s*([a-z_]+)\s*(?::\s*(.*?))?\s*\}$/i);

            if (directive) {
                const name = directive[1].toLowerCase();
                const value = (directive[2] ?? '').trim();

                if (['title', 't'].includes(name)) {
                    meta.title = value;
                } else if (['key', 'k'].includes(name)) {
                    meta.key = value;
                } else if (name === 'capo' && /^\d{1,2}$/.test(value)) {
                    meta.capo = Number(value);
                } else if (['start_of_chorus', 'soc'].includes(name)) {
                    startPart('chorus', true);
                } else if (['start_of_verse', 'sov'].includes(name)) {
                    startPart('verse', true);
                } else if (['start_of_bridge', 'sob'].includes(name)) {
                    startPart('bridge', true);
                } else if (/^(end_of_|eo)/.test(name)) {
                    close();
                    explicitPart = false;
                } else if (name === 'chorus') {
                    close();
                    blocks.push({ type: 'ref' });
                } else if (['comment', 'c', 'ci'].includes(name)) {
                    const label = matchLabel(value);

                    if (label) {
                        startPart(label.part);
                    }
                }

                continue;
            }
        }

        // Osa nimetus ("Refr.", "Salm 2" jne)
        const label = matchLabel(trimmed);

        if (label) {
            close();
            const following = lines[i + 1];

            // Üksik "Refr." ilma järgneva tekstita = refrääni viide
            if (label.part === 'chorus' && !label.rest && (following === undefined || following.trim() === '')) {
                blocks.push({ type: 'ref' });

                continue;
            }

            nextPart = label.part;

            if (label.rest) {
                push(isChordPro ? chordProLine(label.rest) : escapeHtml(label.rest));
            }

            continue;
        }

        if (isChordPro) {
            push(chordProLine(line));

            continue;
        }

        // Akordid rea kohal
        if (isChordLine(trimmed)) {
            const next = lines[i + 1]?.trimEnd() ?? '';

            if (next.trim() !== '' && !isChordLine(next.trim()) && !matchLabel(next.trim())) {
                let lyric = next;
                let shift = 0;
                const number = lyric.match(VERSE_NUMBER);

                // "1. Rida" alustab uut salmi; akordide positsioonid nihutatakse numbri võrra
                if (number) {
                    startPart('verse');
                    shift = number[0].length;
                    lyric = lyric.slice(shift);
                }

                push(mergeChordLine(line, lyric, shift));
                i++;
            } else {
                // Ainult akordid (vahemäng, sissejuhatus)
                push(mergeChordLine(line, ''));
            }

            continue;
        }

        // Tavaline tekstirida
        const number = trimmed.match(VERSE_NUMBER);

        if (number) {
            startPart('verse');
            push(escapeHtml(trimmed.slice(number[0].length)));
        } else {
            push(escapeHtml(trimmed));
        }
    }

    close();

    const html = blocks
        .map((block) => {
            if (block.type === 'ref') {
                return '<p class="song-ref" data-ref="chorus" contenteditable="false"></p>';
            }

            const rows = block.lines.map((row) => `<p>${row}</p>`).join('');

            return `<section class="song-part" data-part="${block.part}">${rows}</section>`;
        })
        .join('');

    return { html, meta };
}
