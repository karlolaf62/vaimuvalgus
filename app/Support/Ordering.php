<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

// Käsitsi järjestuse (veerg sort_order) muutmine ↑/↓ nuppudega
class Ordering
{
    /**
     * Liigutab kirjet ühe koha võrra üles või alla oma "naabrite" seas
     * ja nummerdab kõik naabrid uuesti (1, 2, 3, ...).
     *
     * @param  Builder  $siblings  päring, mis valib kõik samas loendis olevad kirjed (nt sama kategooria dokumendid)
     * @param  string  $direction  'up' või 'down'
     */
    public static function move(Model $item, Builder $siblings, string $direction): void
    {
        $ids = (clone $siblings)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();

        $index = array_search($item->getKey(), $ids);
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index === false || ! isset($ids[$target])) {
            return;
        }

        [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];

        DB::transaction(function () use ($ids, $item) {
            foreach ($ids as $position => $id) {
                $item->newQuery()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });
    }

    // Järgmine vaba järjekorranumber (uus kirje loendi lõppu)
    public static function next(Builder $siblings): int
    {
        return (int) (clone $siblings)->max('sort_order') + 1;
    }
}
