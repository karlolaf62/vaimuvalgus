<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SongRequest;
use App\Models\Author;
use App\Models\Category;
use App\Models\Song;
use App\Support\HtmlCleaner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Muusikapalade haldus
class SongController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $category = $request->query('category'); // kategooria id või 'none' (kategooriata)
        $status = $request->query('status');

        $songs = Song::query()
            ->with('category:id,name')
            // Otsing pealkirjast ja numbrist laulikus
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('source_number', $search);
            }))
            ->when($category === 'none', fn ($query) => $query->whereNull('category_id'))
            ->when(ctype_digit((string) $category), fn ($query) => $query->where('category_id', (int) $category))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->alphabetical()
            ->paginate(25)
            ->withQueryString();

        return view('admin.songs.index', [
            'songs' => $songs,
            'categories' => $this->categories(),
            'filters' => ['q' => $search, 'category' => $category, 'status' => $status],
        ]);
    }

    public function create(Request $request): View
    {
        $song = new Song([
            'category_id' => ctype_digit((string) $request->query('category')) ? (int) $request->query('category') : null,
            'is_published' => false,
        ]);

        return view('admin.songs.create', [
            'song' => $song,
            'categories' => $this->categories(),
        ]);
    }

    public function store(SongRequest $request): RedirectResponse
    {
        $song = Song::create($this->songData($request));

        // Pärast lisamist avatakse muutmisleht, kus saab lisada viiteid
        return redirect()
            ->route('admin.songs.edit', $song)
            ->with('status', "Laul „{$song->title}” on lisatud.");
    }

    public function edit(Song $song): View
    {
        $song->load(['links', 'authors']);

        return view('admin.songs.edit', [
            'song' => $song,
            'categories' => $this->categories(),
            'authorOptions' => Author::alphabetical()->get(['id', 'name', 'sort_name', 'born', 'died']),
        ]);
    }

    public function update(SongRequest $request, Song $song): RedirectResponse
    {
        $song->update($this->songData($request));

        return redirect()
            ->route('admin.songs.edit', $song)
            ->with('status', "Laul „{$song->title}” on salvestatud.");
    }

    public function destroy(Song $song): RedirectResponse
    {
        // Viited (koos failidega) kustutatakse mudeli 'deleting' sündmuses
        $song->delete();

        return redirect()
            ->route('admin.songs.index')
            ->with('status', "Laul „{$song->title}” on kustutatud.");
    }

    /**
     * Vormist salvestatavad väljad; sõnad puhastatakse enne salvestamist.
     *
     * @return array<string, mixed>
     */
    private function songData(SongRequest $request): array
    {
        $data = $request->validated();
        $data['lyrics'] = HtmlCleaner::lyrics($data['lyrics']);

        return $data;
    }

    private function categories()
    {
        return Category::ofType(CategoryType::Song)->ordered()->get(['id', 'name']);
    }
}
