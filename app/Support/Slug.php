<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// URL-i lühinime (slug) genereerimine
class Slug
{
    /**
     * Genereerib tekstist unikaalse lühinime antud mudeli tabelis.
     * Kui lühinimi on juba kasutusel, lisatakse lõppu number (-2, -3, ...).
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope  lisatingimused, nt ['type' => 'song']
     */
    public static function unique(string $modelClass, string $text, ?int $ignoreId = null, array $scope = []): string
    {
        // Str::slug teisendab täpitähed (õ → o, ä → a jne)
        $base = Str::slug($text) ?: 'kirje';
        $base = Str::limit($base, 160, '');

        $slug = $base;
        $counter = 2;

        while (static::exists($modelClass, $slug, $ignoreId, $scope)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     */
    private static function exists(string $modelClass, string $slug, ?int $ignoreId, array $scope): bool
    {
        return $modelClass::query()
            ->where('slug', $slug)
            ->where($scope)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
