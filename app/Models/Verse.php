<?php

namespace App\Models;

use App\Enums\VerseSection;
use Database\Factories\VerseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Salm salmiribale; jaotis määrab, millise peamenüü osa loendilehtedel salmi näidatakse
#[Fillable(['section', 'text', 'is_pinned'])]
class Verse extends Model
{
    /** @use HasFactory<VerseFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'section' => VerseSection::class,
            'is_pinned' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Ühe jaotise piires saab püsiv olla ainult üks salm:
        // uue püsiva salmi salvestamisel eemaldatakse püsivus teistelt
        static::saved(function (Verse $verse) {
            if ($verse->is_pinned) {
                static::query()
                    ->whereKeyNot($verse->id)
                    ->where('section', $verse->section)
                    ->where('is_pinned', true)
                    ->update(['is_pinned' => false]);
            }
        });
    }

    /**
     * Salmiribal näidatav salm: jaotise püsiv salm, selle puudumisel juhuslik.
     * Kui jaotises salme pole, valitakse samamoodi üldiste salmide seast.
     */
    public static function pick(VerseSection $section = VerseSection::General): ?self
    {
        $verse = static::pickFrom($section);

        if (! $verse && $section !== VerseSection::General) {
            $verse = static::pickFrom(VerseSection::General);
        }

        return $verse;
    }

    private static function pickFrom(VerseSection $section): ?self
    {
        $query = static::query()->where('section', $section);

        return (clone $query)->where('is_pinned', true)->first(['id', 'text'])
            ?? $query->inRandomOrder()->first(['id', 'text']);
    }
}
