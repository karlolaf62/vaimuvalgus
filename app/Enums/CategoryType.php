<?php

namespace App\Enums;

// Kategooria liik: kas dokumentide või muusikapalade kategooria
// Juhtumite järjekord määrab järjekorra filtrites ja valikutes (laulud enne dokumente, nagu peamenüüs)
enum CategoryType: string
{
    case Song = 'song';
    case Document = 'document';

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
