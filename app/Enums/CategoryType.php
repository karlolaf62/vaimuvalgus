<?php

namespace App\Enums;

// Kategooria liik: kas dokumentide või muusikapalade kategooria
enum CategoryType: string
{
    case Document = 'document';
    case Song = 'song';

    // Eestikeelne nimetus kasutajaliidese jaoks
    public function label(): string
    {
        return match ($this) {
            self::Document => 'Dokument',
            self::Song => 'Muusikapala',
        };
    }

    // Mitmuse nimetus (nt filtrites)
    public function pluralLabel(): string
    {
        return match ($this) {
            self::Document => 'Dokumendid',
            self::Song => 'Muusikapalad',
        };
    }
}
