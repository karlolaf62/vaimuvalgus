<?php

namespace App\Support;

use App\Enums\CategoryType;
use App\Models\Author;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Document;
use App\Models\Song;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

// sitemap.xml kirjed: ainult avalikult nähtavad lehed koos viimase sisulise muutmise ajaga.
// changefreq ja priority jäetakse välja, sest Google eirab neid.
class Sitemap
{
    /**
     * @return Collection<int, array{loc: string, lastmod: ?Carbon}>
     */
    public static function entries(): Collection
    {
        // Muutmisaeg arvestab ka viidete (ja dokumendil peatükkide) muutusi
        $songs = Song::publiclyVisible()
            ->select(['id', 'category_id', 'slug', 'updated_at'])
            ->withMax('links', 'updated_at')
            ->orderBy('title')
            ->get()
            ->each(fn (Song $song) => $song->lastmod = static::latest(
                $song->updated_at, $song->links_max_updated_at,
            ));

        $documents = Document::publiclyVisible()
            ->select(['id', 'category_id', 'slug', 'updated_at'])
            ->withMax('links', 'updated_at')
            ->withMax('chapters', 'updated_at')
            ->orderBy('title')
            ->get()
            ->each(fn (Document $document) => $document->lastmod = static::latest(
                $document->updated_at, $document->links_max_updated_at, $document->chapters_max_updated_at,
            ));

        $authors = Author::published()
            ->select(['id', 'slug', 'updated_at'])
            ->withMax('links', 'updated_at')
            ->alphabetical()
            ->get()
            ->each(fn (Author $author) => $author->lastmod = static::latest(
                $author->updated_at, $author->links_max_updated_at,
            ));

        $entries = collect();
        $add = fn (string $loc, ?Carbon $lastmod) => $entries->push(['loc' => $loc, 'lastmod' => $lastmod]);

        $add(route('home'), static::latest(...$songs->pluck('lastmod'), ...$documents->pluck('lastmod'), ...$authors->pluck('lastmod')));

        // Laulud: loend, kategooriad, laulud
        $add(route('songs.index'), $songs->max('lastmod'));
        foreach (static::categories(CategoryType::Song) as $category) {
            $add(route('songs.category', $category->slug), $songs->where('category_id', $category->id)->max('lastmod'));
        }
        $songs->each(fn (Song $song) => $add(route('songs.show', $song->slug), $song->lastmod));

        // Dokumendid: loend, kategooriad, dokumendid
        $add(route('documents.index'), $documents->max('lastmod'));
        foreach (static::categories(CategoryType::Document) as $category) {
            $add(route('documents.category', $category->slug), $documents->where('category_id', $category->id)->max('lastmod'));
        }
        $documents->each(fn (Document $document) => $add(route('documents.show', $document->slug), $document->lastmod));

        // Peatükkide täistekstid ainult siis, kui neid tohib indekseerida (config/seo.php)
        if (config('seo.index_chapters')) {
            Chapter::withoutText()
                ->whereNotNull('body')
                ->whereIn('document_id', $documents->modelKeys())
                ->orderBy('document_id')
                ->orderBy('sort_order')
                ->get()
                ->each(fn (Chapter $chapter) => $add(route('chapters.show', $chapter->urlKey()), $chapter->updated_at));
        }

        // Autorid: loend ja autorite lehed
        $add(route('authors.index'), $authors->max('lastmod'));
        $authors->each(fn (Author $author) => $add(route('authors.show', $author->slug), $author->lastmod));

        return $entries;
    }

    // Nähtavad kategooriad, milles on avaldatud sisu (sama reegel nagu avalehel)
    private static function categories(CategoryType $type): Collection
    {
        $relation = $type === CategoryType::Song ? 'songs' : 'documents';

        return Category::ofType($type)
            ->visible()
            ->whereHas($relation, fn ($query) => $query->published())
            ->ordered()
            ->get(['id', 'slug']);
    }

    // Hiliseim kuupäev antud väärtustest (tühjad jäetakse vahele) või null
    private static function latest(mixed ...$dates): ?Carbon
    {
        return collect($dates)
            ->filter()
            ->map(fn ($date) => Carbon::make($date))
            ->max();
    }
}
