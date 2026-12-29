// MusicXML (MuseScore Studio eksport .musicxml) → ChordPro tekst laulu impordi dialoogi jaoks.
// Kirjeldus: doc/planning/lyrics-editor.md punkt 3.5
//
// Rea vahetus tuleb noodirea vahetusest (print new-system / new-page), salm laulusõnade numbrist.
// Suured ja väikesed tähed jäävad nii, nagu need noodis on.

import { isValidChord } from './chords-core.js';

// Akordi liigi lühend, kui failis pole valmis teksti (kind text="...")
const KINDS = {
    'major': '', 'minor': 'm', 'dominant': '7', 'major-seventh': 'maj7', 'minor-seventh': 'm7',
    'diminished': 'dim', 'augmented': 'aug', 'diminished-seventh': 'dim7', 'half-diminished': 'm7b5',
    'augmented-seventh': 'aug7', 'major-minor': 'm(maj7)', 'major-sixth': '6', 'minor-sixth': 'm6',
    'dominant-ninth': '9', 'major-ninth': 'maj9', 'minor-ninth': 'm9', 'dominant-11th': '11',
    'minor-11th': 'm11', 'dominant-13th': '13', 'suspended-second': 'sus2', 'suspended-fourth': 'sus4',
    'power': '5',
};

const ACCIDENTALS = { '-1': 'b', '1': '#' };
// Helistikud kvindiringil: indeks = märkide arv + 7
const MAJOR_KEYS = ['Cb', 'Gb', 'Db', 'Ab', 'Eb', 'Bb', 'F', 'C', 'G', 'D', 'A', 'E', 'B', 'F#', 'C#'];
const MINOR_KEYS = ['Abm', 'Ebm', 'Bbm', 'Fm', 'Cm', 'Gm', 'Dm', 'Am', 'Em', 'Bm', 'F#m', 'C#m', 'G#m', 'D#m', 'A#m'];

const textOf = (element, selector) => element.querySelector(selector)?.textContent.trim() ?? '';
const numberOf = (element, selector) => Number(textOf(element, selector)) || 0;

function chordName(harmony) {
    const kind = harmony.querySelector('kind');
    const step = textOf(harmony, 'root-step');

    // Akordita koht (N.C.) või rooma numbriga akord
    if (!step || kind?.textContent.trim() === 'none') {
        return null;
    }

    const root = step + (ACCIDENTALS[textOf(harmony, 'root-alter')] ?? '');
    const degrees = Array.from(harmony.querySelectorAll('degree')).map((degree) => {
        const type = textOf(degree, 'degree-type');
        const accidental = ACCIDENTALS[textOf(degree, 'degree-alter')] ?? '';
        const prefix = type === 'subtract' ? 'no' : (type === 'add' && !accidental ? 'add' : '');

        return prefix + accidental + textOf(degree, 'degree-value');
    }).join('');
    const bassStep = textOf(harmony, 'bass-step');
    const bass = bassStep ? '/' + bassStep + (ACCIDENTALS[textOf(harmony, 'bass-alter')] ?? '') : '';
    const fallback = KINDS[kind?.textContent.trim()] ?? '';
    const name = root + (kind?.getAttribute('text') ?? fallback) + degrees + bass;

    // Tekstis võib olla sümbol, mida akordi süntaks ei luba (nt △)
    return isValidChord(name) ? name : root + fallback + degrees + bass;
}

// Ühe noodi laulusõnad: mitu silpi samal noodil (elision) ühendatakse
function readLyric(lyric) {
    const text = Array.from(lyric.children)
        .filter((child) => ['text', 'elision'].includes(child.nodeName))
        .map((child) => (child.nodeName === 'elision' ? ' ' : child.textContent))
        .join('');
    const syllabic = Array.from(lyric.querySelectorAll('syllabic')).at(-1)?.textContent;

    return { text, continues: ['begin', 'middle'].includes(syllabic) };
}

// Kogub partiidest akordid ja silbid koos ajaga (akordid ja sõnad võivad olla eri partiides)
function collect(root) {
    const chords = [];
    const verses = new Map();
    const parts = Array.from(root.querySelectorAll(':scope > part'));
    const lyricPart = parts.find((part) => part.querySelector('lyric'));
    const chordPart = lyricPart?.querySelector('harmony') ? lyricPart : parts.find((part) => part.querySelector('harmony'));
    const breaks = new Set();

    parts.forEach((part) => part.querySelectorAll(':scope > measure').forEach((measure, index) => {
        if (index > 0 && measure.querySelector('print[new-system="yes"], print[new-page="yes"]')) {
            breaks.add(index);
        }
    }));

    for (const part of new Set([lyricPart, chordPart].filter(Boolean))) {
        let divisions = 1;
        let line = 0;

        part.querySelectorAll(':scope > measure').forEach((measure, index) => {
            line += breaks.has(index) ? 1 : 0;
            let position = 0;
            let noteStart = 0;
            const timeAt = (offset) => index * 1000 + Math.round(offset * 1000) / 1000;

            for (const element of measure.children) {
                const duration = numberOf(element, ':scope > duration') / divisions;

                if (element.nodeName === 'attributes') {
                    divisions = numberOf(element, 'divisions') || divisions;
                } else if (element.nodeName === 'backup') {
                    position -= duration;
                } else if (element.nodeName === 'forward') {
                    position += duration;
                } else if (element.nodeName === 'harmony' && part === chordPart) {
                    const chord = chordName(element);
                    const offset = numberOf(element, ':scope > offset') / divisions;

                    if (chord) {
                        chords.push({ time: timeAt(position + offset), line, chord });
                    }
                } else if (element.nodeName === 'note') {
                    // Kooskõla järgmine noot algab koos eelmisega
                    if (!element.querySelector(':scope > chord')) {
                        noteStart = position;
                        position += duration;
                    }

                    if (part !== lyricPart) {
                        continue;
                    }

                    for (const lyric of element.querySelectorAll(':scope > lyric')) {
                        const number = lyric.getAttribute('number') ?? '1';
                        const syllables = verses.get(number) ?? new Map();
                        const time = timeAt(noteStart);

                        verses.set(number, syllables);

                        // Mitme hääle samad sõnad võetakse üks kord
                        if (!syllables.has(time)) {
                            syllables.set(time, { time, line, ...readLyric(lyric) });
                        }
                    }
                }
            }
        });
    }

    return {
        chords: chords.sort((a, b) => a.time - b.time),
        verses: [...verses.entries()]
            .sort(([a], [b]) => a.localeCompare(b, undefined, { numeric: true }))
            .map(([, syllables]) => [...syllables.values()].sort((a, b) => a.time - b.time)),
    };
}

// Ühe salmi read ChordPro kujul; akord läheb järgmise silbi ette või rea lõppu
function verseText(syllables, chords) {
    const lines = [];
    let previous = null;

    // Salmi number ("1. ") noodis: salmid nummerdatakse saidil automaatselt
    syllables[0].text = syllables[0].text.replace(/^\s*\d+\s*[.)]\s*/, '');

    const pending = chords.filter((chord) => syllables.some((syllable) => syllable.line === chord.line));
    const takeChords = (condition) => {
        let text = '';

        while (pending.length && condition(pending[0])) {
            text += `[${pending.shift().chord}]`;
        }

        return text;
    };

    for (const syllable of syllables) {
        if (previous && syllable.line !== previous.line) {
            lines[lines.length - 1] += takeChords((chord) => chord.line < syllable.line);
        }

        // Rida ei katkestata sõna keskel
        if (!previous || (syllable.line !== previous.line && !previous.continues)) {
            lines.push('');
        }

        lines[lines.length - 1] += takeChords((chord) => chord.time <= syllable.time)
            + syllable.text.trim() + (syllable.continues ? '' : ' ');
        previous = syllable;
    }

    lines[lines.length - 1] += takeChords(() => true);

    return lines.map((line) => line.replace(/\s+/g, ' ').trim()).join('\n');
}

// Noodilehele trükitud tekst (type: title, composer)
function readCredit(root, type) {
    const credit = Array.from(root.querySelectorAll('credit'))
        .find((element) => textOf(element, 'credit-type') === type);

    return credit ? textOf(credit, 'credit-words') : '';
}

// ChordPro direktiivi väärtus peab olema ühel real ja ilma looksulgudeta
const cleanValue = (value) => value.replace(/[{}]/g, '').replace(/\s+/g, ' ').trim();

function readTitle(root) {
    const title = readCredit(root, 'title') || textOf(root, 'movement-title') || textOf(root, 'work-title');

    return title === 'Untitled score' ? '' : cleanValue(title);
}

// Viisi autor: lehele trükitud nimi on tähtsam kui faili metaandmed (need võivad erineda)
function readComposer(root) {
    const composer = readCredit(root, 'composer') || textOf(root, 'creator[type="composer"]');

    // MuseScore'i täitmata välja vaiketekst
    return composer === 'Composer / arranger' ? '' : cleanValue(composer);
}

// Mažoor või minoor: kui fail seda ei ütle, otsustab laulu viimane akord
function readKey(root, chords) {
    const key = root.querySelector('key');

    if (!key?.querySelector('fifths')) {
        return '';
    }

    const index = numberOf(key, 'fifths') + 7;
    const minor = MINOR_KEYS[index];
    const lastChord = chords.at(-1)?.chord ?? '';
    const isMinor = textOf(key, 'mode') === 'minor'
        || (!key.querySelector('mode') && lastChord.startsWith(minor) && !lastChord.startsWith(minor + 'aj'));

    return (isMinor ? minor : MAJOR_KEYS[index]) ?? '';
}

/**
 * Teisendab MusicXML faili sisu ChordPro tekstiks (parseSongText oskab seda lugeda).
 *
 * @throws {Error} kui fail ei ole sobiv või selles pole laulusõnu (teade on kasutajale näitamiseks)
 */
export function musicXmlToChordPro(xml) {
    const root = new DOMParser().parseFromString(xml, 'application/xml').documentElement;

    if (root.nodeName !== 'score-partwise') {
        throw new Error('See ei ole sobiv MusicXML fail. Ekspordi noot MuseScore Studios vormingusse .musicxml.');
    }

    const { chords, verses } = collect(root);

    if (!verses.length) {
        throw new Error('Failis ei ole laulusõnu.');
    }

    const title = readTitle(root);
    const key = readKey(root, chords);
    const composer = readComposer(root);
    const header = [
        title && `{title: ${title}}`,
        composer && `{composer: ${composer}}`,
        key && `{key: ${key}}`,
    ].filter(Boolean).join('\n');

    return [header, ...verses.map((syllables) => verseText(syllables, chords))].filter(Boolean).join('\n\n');
}
