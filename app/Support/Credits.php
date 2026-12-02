<?php

namespace App\Support;

use App\Enums\AuthorRole;
use App\Models\Author;
use Illuminate\Support\Collection;

// Autorite read avalikul lehel ("Sõnad: X · Viis: Y")
class Credits
{
    /**
     * Rühmitab seotud autorid rollide kaupa. Kui rollis pole ühtki seotud autorit,
     * kasutatakse varuks tekstivälja väärtust (nt laulu lyrics_author).
     *
     * @param  Collection<int, Author>  $authors  seotud autorid (pivot->role)
     * @param  array<int, AuthorRole>  $roles  rollid kuvamise järjekorras
     * @param  array<string, ?string>  $fallbacks  rolli väärtus => tekst
     * @return array<string, array<int, Author|string>> rolli nimetus => autorid või tekst
     */
    public static function build(Collection $authors, array $roles, array $fallbacks = []): array
    {
        $credits = [];

        foreach ($roles as $role) {
            $items = $authors->filter(fn (Author $author) => $author->pivot->role === $role->value)->values()->all();

            if (! $items && filled($fallbacks[$role->value] ?? null)) {
                $items = [$fallbacks[$role->value]];
            }

            if ($items) {
                $credits[$role->label()] = $items;
            }
        }

        return $credits;
    }
}
