<?php

namespace App\Http\Controllers;

use App\Enums\VerseSection;
use App\Models\Author;
use App\Models\Verse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Avalik pool: autorite loend ja autori leht.
// Külalisele näidatakse ainult avaldatud autoreid; sisselogitud administraator näeb eelvaatena ka mustandeid (autori lehel).
class AuthorController extends Controller
{
    // Avaldatud autorid tähestikulises järjekorras (perekonnanime järgi)
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $authors = Author::query()
            ->published()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where('name', 'like', $like)
                    ->orWhere('sort_name', 'like', $like)
                    ->orWhere('keywords', 'like', $like);
            }))
            ->alphabetical()
            ->get(['id', 'name', 'sort_name', 'slug', 'photo', 'born', 'died', 'occupation', 'summary']);

        return view('authors.index', [
            // Rühmitamine järjestusnime algustähe järgi
            'groups' => $authors->groupBy(fn (Author $author) => mb_strtoupper(mb_substr($author->sort_name, 0, 1))),
            'search' => $search,
            // Salmiriba: autorite jaotise salm
            'verseBar' => Verse::pick(VerseSection::Author),
        ]);
    }

    public function show(Author $author): View
    {
        $isAdmin = auth()->check();

        // Mustandit näeb ainult sisselogitud administraator (eelvaade)
        abort_unless($author->is_published || $isAdmin, 404);

        // Külalisele ainult avalikult nähtavad laulud ja dokumendid
        $author->load([
            'links',
            'songs' => fn ($query) => $query->when(! $isAdmin, fn ($query) => $query->publiclyVisible())->orderBy('title'),
            'documents' => fn ($query) => $query->when(! $isAdmin, fn ($query) => $query->publiclyVisible())->orderBy('title'),
        ]);

        return view('authors.show', [
            'author' => $author,
            // Laul võib olla seotud mitmes rollis (nt sõnad ja viis) – näidatakse üks kord koos rollidega
            'songs' => $author->songs->groupBy('id'),
            'documents' => $author->documents->groupBy('id'),
        ]);
    }
}
