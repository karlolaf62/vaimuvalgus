<?php

namespace App\Enums;

// Salmi jaotis: millise peamenüü osa loendilehtedel salmi näidatakse
enum VerseSection: string
{
    // Järjekord nagu peamenüüs: üldine (avaleht), laulud, dokumendid, autorid
    case General = 'general';
    case Song = 'song';
    case Document = 'document';
    case Author = 'author';

    // Eestikeelne nimetus kasutajaliidese jaoks
    public function label(): string
    {
        return match ($this) {
            self::General => 'Üldine',
            self::Song => 'Muusikapalad',
            self::Document => 'Dokumendid',
            self::Author => 'Autorid',
        };
    }

    // Selgitus halduse vormis: kus salmi näidatakse
    public function description(): string
    {
        return match ($this) {
            self::General => 'avaleht; ka teistes jaotistes, kui neil oma salme pole',
            self::Song => 'laulude loend ja laulude kategooriad',
            self::Document => 'dokumentide loend ja dokumentide kategooriad',
            self::Author => 'autorite loend',
        };
    }
}
