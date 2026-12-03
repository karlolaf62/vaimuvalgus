<?php

namespace App\Enums;

// Salmi jaotis: millise peamenüü osa loendilehtedel salmi näidatakse
enum VerseSection: string
{
    case General = 'general';
    case Document = 'document';
    case Song = 'song';
    case Author = 'author';

    // Eestikeelne nimetus kasutajaliidese jaoks
    public function label(): string
    {
        return match ($this) {
            self::General => 'Üldine',
            self::Document => 'Dokumendid',
            self::Song => 'Muusikapalad',
            self::Author => 'Autorid',
        };
    }

    // Selgitus halduse vormis: kus salmi näidatakse
    public function description(): string
    {
        return match ($this) {
            self::General => 'avaleht; ka teistes jaotistes, kui neil oma salme pole',
            self::Document => 'dokumentide loend ja dokumentide kategooriad',
            self::Song => 'laulude loend ja laulude kategooriad',
            self::Author => 'autorite loend',
        };
    }
}
