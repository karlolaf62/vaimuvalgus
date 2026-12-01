<?php

namespace App\Enums;

// Autori roll laulu või dokumendi juures
enum AuthorRole: string
{
    case Author = 'author';
    case Lyrics = 'lyrics';
    case Music = 'music';
    case Translation = 'translation';
    case Compiler = 'compiler';

    // Eestikeelne nimetus kasutajaliidese jaoks
    public function label(): string
    {
        return match ($this) {
            self::Author => 'Autor',
            self::Lyrics => 'Sõnad',
            self::Music => 'Viis',
            self::Translation => 'Tõlge',
            self::Compiler => 'Koostaja',
        };
    }

    // Laulude juures kasutatavad rollid
    public static function forSongs(): array
    {
        return [self::Lyrics, self::Music, self::Translation];
    }

    // Dokumentide juures kasutatavad rollid
    public static function forDocuments(): array
    {
        return [self::Author, self::Translation, self::Compiler];
    }
}
