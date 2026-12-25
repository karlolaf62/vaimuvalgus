// Transponeerimine MuseScore'i eeskujul: sihthelistiku või intervalli järgi.
// Kasutavad avalik laululeht (song.js) ja redaktori plugin (tinymce/chords.js).
// Kirjeldus: doc/planning/lyrics-editor.md punkt 5.3
//
// Noote nihutatakse kvindiringil (… Bb F C G D A E B F# …), mitte pooltoonide kaupa. Nii tuleb õige
// kirjapilt ise välja: G → B (+4 kvinti) muudab D/F# → F#/A#, G → Cb (−8 kvinti) muudab D/F# → Gb/Bb.
// "Nihe" (shift) tähendab selles failis alati sammude arvu kvindiringil; 0 = muutmata.

const NATURALS = ['F', 'C', 'G', 'D', 'A', 'E', 'B'];

// Helistike valik võtmemärkide järgi: −7 (7 bemolli) … 7 (7 dieesi)
export const SIGNATURES = Array.from({ length: 15 }, (_, i) => i - 7);

// Intervallid: [nihe kvindiringil, nimetus, pooltoone]
export const INTERVALS = [
    [-5, 'väike sekund', 1],
    [2, 'suur sekund', 2],
    [-3, 'väike terts', 3],
    [4, 'suur terts', 4],
    [-1, 'kvart', 5],
    [6, 'suurendatud kvart', 6],
    [-6, 'vähendatud kvint', 6],
    [1, 'kvint', 7],
    [-4, 'väike sekst', 8],
    [3, 'suur sekst', 9],
    [-2, 'väike septim', 10],
    [5, 'suur septim', 11],
];

// Noodi koht kvindiringil (C = 0, G = 1, F = −1, F# = 6, Bb = −2)
function noteToFifths(note) {
    const accidental = { '#': 7, b: -7 }[note[1]] ?? 0;

    return NATURALS.indexOf(note[0]) - 1 + accidental;
}

// Koht kvindiringil → noot; topeltmärgid asendatakse lihtsama noodiga (F## → G)
function fifthsToNote(fifths) {
    while (fifths > 12) {
        fifths -= 12;
    }

    while (fifths < -8) {
        fifths += 12;
    }

    const accidental = fifths > 5 ? '#' : (fifths < -1 ? 'b' : '');

    return NATURALS[(fifths + 1 + 7) % 7] + accidental;
}

// Helistik → { signature: võtmemärkide arv (bemollid miinusega), minor }; vigane või puuduv → null
export function parseKey(key) {
    const match = (key ?? '').trim().match(/^([A-G][#b]?)(m?)$/);

    return match
        ? { signature: noteToFifths(match[1]) - (match[2] ? 3 : 0), minor: match[2] === 'm' }
        : null;
}

// Võtmemärgid → helistiku nimi, nt 3 → 'A' või 'F#m'
export function keyName(signature, minor = false) {
    return fifthsToNote(signature + (minor ? 3 : 0)) + (minor ? 'm' : '');
}

// Valiku tekst: mažoor ja paralleelminoor koos, nt 'A / F#m'
export function signatureLabel(signature) {
    return `${keyName(signature)} / ${keyName(signature, true)}`;
}

// Nihe pooltoonides, lähim suund (−5…+6)
export function shiftToSemitones(shift) {
    const semitones = (((shift * 7) % 12) + 12) % 12;

    return semitones > 6 ? semitones - 12 : semitones;
}

// Pooltoonid → nihe; valitakse kõige vähemate märkidega helistik (võrdse puhul: üles dieesid, alla bemollid)
export function shiftForSemitones(key, semitones, down = semitones < 0) {
    const base = (((semitones * 7) % 12) + 12) % 12;

    if (base === 0) {
        return 0;
    }

    const signature = parseKey(key)?.signature ?? 0;
    const accidentals = (shift) => Math.abs(signature + shift);

    return (down ? [base - 12, base] : [base, base - 12])
        .reduce((best, shift) => (accidentals(shift) < accidentals(best) ? shift : best));
}

// Nihe sihthelistikku (võtmemärkide järgi)
export function shiftToSignature(key, signature) {
    return signature - (parseKey(key)?.signature ?? 0);
}

// Praegusele nihkele intervalli lisamine; üle 7 märgiga helistik asendatakse samakõlalisega (G# → Ab)
export function addInterval(key, shift, interval, down = false) {
    const signature = parseKey(key)?.signature ?? 0;
    let result = shift + (down ? -interval : interval);

    while (signature + result > 7) {
        result -= 12;
    }

    while (signature + result < -7) {
        result += 12;
    }

    return result;
}

// Helistiku transponeerimine (nt 'Em' +2 kvinti → 'F#m'); vigane helistik jääb muutmata
export function transposeKey(key, shift) {
    const parsed = parseKey(key);

    return parsed && shift !== 0 ? keyName(parsed.signature + shift, parsed.minor) : key;
}

// Akordi transponeerimine: muudetakse ainult juurt ja bassi, akordi liik jääb samaks (Bm7#3 → C#m7#3)
export function transposeChord(chord, shift) {
    const match = chord.match(/^([A-G][#b]?)([^/]*)(?:\/([A-G][#b]?))?$/);

    if (!match || shift === 0) {
        return chord;
    }

    const [, root, suffix, bass] = match;
    const move = (note) => fifthsToNote(noteToFifths(note) + shift);

    return move(root) + suffix + (bass ? '/' + move(bass) : '');
}
