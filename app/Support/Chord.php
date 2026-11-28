<?php

namespace App\Support;

// Akordide süntaks (inglise noodinimed: B = si, Bb = si-bemoll; H ei ole lubatud)
// Kirjeldus: doc/planning/lyrics-editor.md punkt 2
class Chord
{
    // Juur A–G (+ # või b), vaba lõpp (akordi liik, max 12 märki, ilma / ja tühikuta), valikuline bass /X
    // Näited: A, Bm7#3, F#m, Bbmaj7, Csus4, C/E, G/F#, E7(b9)
    public const PATTERN = '/^[A-G][#b]?[^\/\s]{0,12}(?:\/[A-G][#b]?)?$/u';

    // Laulu helistik: juur + valikuline 'm' (moll), nt G, Em, F#m, Bb
    public const KEY_PATTERN = '/^[A-G][#b]?m?$/';

    public static function isValid(string $chord): bool
    {
        return (bool) preg_match(self::PATTERN, $chord);
    }
}
