<?php

namespace App\Enums;

// Viite liik: veebiaadress või serverisse laaditud fail (PDF)
enum LinkType: string
{
    case Url = 'url';
    case File = 'file';

    // Eestikeelne nimetus kasutajaliidese jaoks
    public function label(): string
    {
        return match ($this) {
            self::Url => 'Veebiaadress',
            self::File => 'PDF-fail',
        };
    }
}
