<?php

namespace App\Support;

// Akordide süntaks (inglise noodinimed: B = si, Bb = si-bemoll; H ei ole lubatud)
// Kirjeldus: doc/planning/lyrics-editor.md punkt 2. Sama muster on failis resources/js/chords-core.js
class Chord
{
    // Juur A–G (+ # või b), akordi liik (max 12 märki: tähed, numbrid, # + - ( ) ° ø), valikuline bass /X
    // Näited: A, Bm7#3, F#m, Bbmaj7, Csus4, C/E, G/F#, E7(b9), C°, Cø7
    public const PATTERN = '/^[A-G][#b]?[A-Za-z0-9#+()°ø\-]{0,12}(?:\/[A-G][#b]?)?$/u';

    // Laulu helistik: juur + valikuline 'm' (moll), nt G, Em, F#m, Bb
    public const KEY_PATTERN = '/^[A-G][#b]?m?$/';

    public static function isValid(string $chord): bool
    {
        return (bool) preg_match(self::PATTERN, $chord);
    }
}
