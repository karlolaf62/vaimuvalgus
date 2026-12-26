<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DocumentRequest;
use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Support\HeaderImage;
use App\Support\HtmlCleaner;
use App\Support\Ordering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Dokumentide haldus
class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categoryId = $request->integer('category') ?: null;
        $status = $request->query('status');

        $documents = Document::query()
            ->with('category:id,name')
            // Otsing pealkirjast ja peatükkidest (pealkiri, kirjakoht, kirjeldus)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where('title', 'like', $like)
                    ->orWhereHas('chapters', fn ($query) => $query->where('title', 'like', $like)
                        ->orWhere('bible_passage', 'like', $like)
                        ->orWhere('description', 'like', $like));
            }))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            // Kategooria sees käsitsi järjestus, muidu viimati muudetud eespool
            ->when($categoryId, fn ($query) => $query->ordered(), fn ($query) => $query->latest('updated_at'))
            ->paginate(25)
            ->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'categories' => $this->categories(),
            'filters' => ['q' => $search, 'category' => $categoryId, 'status' => $status],
        ]);
    }

    public function create(Request $request): View
    {
        $categories = $this->categories();

        // Vaikimisi kategooria: aadressil antud või "Jutlused" (olemas olevatest esimene, kui seda pole)
        $categoryId = $request->integer('category')
            ?: ($categories->firstWhere('name', 'Jutlused') ?? $categories->first())?->id;

        $document = new Document([
            'category_id' => $categoryId,
            'is_published' => false,
        ]);

        return view('admin.documents.create', [
            'document' => $document,
            'categories' => $categories,
        ]);
    }

    public function store(DocumentRequest $request): RedirectResponse
    {
        $data = $this->documentData($request);
        $data['sort_order'] = Ordering::next(Document::where('category_id', $data['category_id']));

        if ($request->hasFile('header_image')) {
            $data['header_image'] = HeaderImage::store($request->file('header_image'));
        }

        $document = Document::create($data);

        // Pärast lisamist avatakse muutmisleht, kus saab lisada viiteid
        return redirect()
            ->route('admin.documents.edit', $document)
            ->with('status', "Dokument „{$document->title}” on lisatud.");
    }

    public function edit(Document $document): View
    {
        $document->load(['links', 'chapters' => fn ($query) => $query->withoutText(), 'authors']);

        return view('admin.documents.edit', [
            'document' => $document,
            'categories' => $this->categories(),
            'authorOptions' => Author::alphabetical()->get(['id', 'name', 'sort_name', 'born', 'died']),
        ]);
    }

    public function update(DocumentRequest $request, Document $document): RedirectResponse
    {
        $data = $this->documentData($request);

        // Kategooria muutmisel liigub dokument uue kategooria lõppu
        if ((int) $data['category_id'] !== $document->category_id) {
            $data['sort_order'] = Ordering::next(Document::where('category_id', $data['category_id']));
        }

        // Uus pilt asendab vana; linnuke "eemalda" kustutab pildi
        if ($request->hasFile('header_image')) {
            HeaderImage::delete($document->header_image);
            $data['header_image'] = HeaderImage::store($request->file('header_image'));
        } elseif ($request->boolean('remove_header_image')) {
            HeaderImage::delete($document->header_image);
            $data['header_image'] = null;
        }

        $document->update($data);

        return redirect()
            ->route('admin.documents.edit', $document)
            ->with('status', "Dokument „{$document->title}” on salvestatud.");
    }

    public function destroy(Document $document): RedirectResponse
    {
        // Päise pilt ja viited (koos failidega) kustutatakse mudeli 'deleting' sündmuses
        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('status', "Dokument „{$document->title}” on kustutatud.");
    }

    // Järjekorra muutmine kategooria sees
    public function move(Document $document, string $direction): RedirectResponse
    {
        Ordering::move($document, Document::where('category_id', $document->category_id), $direction);

        return back();
    }

    /**
     * Vormist salvestatavad väljad; tekst puhastatakse enne salvestamist.
     *
     * @return array<string, mixed>
     */
    private function documentData(DocumentRequest $request): array
    {
        $data = $request->safe()->except(['header_image', 'remove_header_image']);
        $data['body'] = HtmlCleaner::document($data['body']);

        return $data;
    }

    private function categories()
    {
        return Category::ofType(CategoryType::Document)->ordered()->get(['id', 'name']);
    }
}
