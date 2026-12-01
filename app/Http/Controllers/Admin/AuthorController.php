<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AuthorRequest;
use App\Models\Author;
use App\Support\AuthorPhoto;
use App\Support\HtmlCleaner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Autorite haldus
class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $authors = Author::query()
            ->withCount(['songs', 'documents'])
            // Otsing nimest ja järjestusnimest
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sort_name', 'like', '%'.$search.'%');
            }))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->alphabetical()
            ->paginate(25)
            ->withQueryString();

        return view('admin.authors.index', [
            'authors' => $authors,
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function create(): View
    {
        return view('admin.authors.create', [
            'author' => new Author(['is_published' => false]),
        ]);
    }

    public function store(AuthorRequest $request): RedirectResponse
    {
        $data = $this->authorData($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = AuthorPhoto::store($request->file('photo'));
        }

        $author = Author::create($data);

        // Pärast lisamist avatakse muutmisleht, kus saab lisada viiteid
        return redirect()
            ->route('admin.authors.edit', $author)
            ->with('status', "Autor „{$author->name}” on lisatud.");
    }

    public function edit(Author $author): View
    {
        $author->load([
            'links',
            'songs' => fn ($query) => $query->orderBy('title'),
            'documents' => fn ($query) => $query->orderBy('title'),
        ]);

        return view('admin.authors.edit', ['author' => $author]);
    }

    public function update(AuthorRequest $request, Author $author): RedirectResponse
    {
        $data = $this->authorData($request);

        // Uus pilt asendab vana; linnuke "eemalda" kustutab pildi
        if ($request->hasFile('photo')) {
            AuthorPhoto::delete($author->photo);
            $data['photo'] = AuthorPhoto::store($request->file('photo'));
        } elseif ($request->boolean('remove_photo')) {
            AuthorPhoto::delete($author->photo);
            $data['photo'] = null;
        }

        $author->update($data);

        return redirect()
            ->route('admin.authors.edit', $author)
            ->with('status', "Autor „{$author->name}” on salvestatud.");
    }

    public function destroy(Author $author): RedirectResponse
    {
        // Portree ja viited kustutatakse mudeli 'deleting' sündmuses, seosed andmebaasis (cascade)
        $author->delete();

        return redirect()
            ->route('admin.authors.index')
            ->with('status', "Autor „{$author->name}” on kustutatud.");
    }

    /**
     * Vormist salvestatavad väljad; elulugu puhastatakse enne salvestamist.
     *
     * @return array<string, mixed>
     */
    private function authorData(AuthorRequest $request): array
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);
        $data['biography'] = HtmlCleaner::document($data['biography'] ?? null) ?: null;

        return $data;
    }
}
