<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Enums\VerseSection;
use App\Models\Category;
use App\Models\Song;
use App\Models\Verse;
use App\Support\ChordRenderer;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Avalik pool: laulude loend ja laululeht.
// Külalisele näidatakse ainult avaldatud laule, mis ei ole peidetud kategoorias;
// sisselogitud administraator näeb eelvaatena ka mustandeid ja peidetud kategooriaid.
class SongController extends Controller
{
    // Kõik laulud või ühe kategooria laulud tähestikulises järjekorras
    public function index(Request $request, ?string $categorySlug = null): View
    {
        $isAdmin = auth()->check();

        $category = $categorySlug
            ? Category::ofType(CategoryType::Song)->where('slug', $categorySlug)->firstOrFail()
            : null;

        abort_if($category?->is_hidden && ! $isAdmin, 404);

        $search = trim((string) $request->query('q'));

        $songs = Song::query()
            ->when(! $category || ! $isAdmin, fn ($query) => $query->publiclyVisible())
            ->when($category && $isAdmin, fn ($query) => $query->published())
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('source_number', $search)
                    ->orWhere('keywords', 'like', '%'.$search.'%');
            }))
            ->alphabetical()
            ->get(['id', 'title', 'slug', 'music_key', 'source', 'source_number']);

        // Kategooriad, milles on avaldatud laule (peidetud kategooriaid ei näidata)
        $categories = Category::ofType(CategoryType::Song)
            ->visible()
            ->whereHas('songs', fn ($query) => $query->published())
            ->ordered()
            ->get(['id', 'name', 'slug']);

        return view('songs.index', [
            'songs' => $songs,
            // Rühmitamine algustähe järgi
            'groups' => $songs->groupBy(fn (Song $song) => mb_strtoupper(mb_substr($song->title, 0, 1))),
            'categories' => $categories,
            'category' => $category,
            'search' => $search,
            // Salmiriba: laulude jaotise salm (sama kõigis laulude kategooriates)
            'verseBar' => Verse::pick(VerseSection::Song),
        ]);
    }

    public function show(Song $song): View
    {
        $song->load(['category:id,name,slug,is_hidden', 'links', 'authors']);

        // Mustandit või peidetud kategooria laulu näeb ainult sisselogitud administraator (eelvaade)
        abort_unless($song->isPubliclyVisible() || auth()->check(), 404);

        return view('songs.show', [
            'song' => $song,
            'lyrics' => ChordRenderer::render($song->lyrics),
        ]);
    }
}
