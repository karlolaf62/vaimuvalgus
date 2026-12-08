<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Enums\VerseSection;
use App\Models\Category;
use App\Models\Document;
use App\Models\Verse;
use Illuminate\View\View;

// Avalik pool: dokumendid kategooriate kaupa ja dokumendi leht.
// Külalisele näidatakse ainult avaldatud dokumente, mis ei ole peidetud kategoorias;
// sisselogitud administraator näeb eelvaatena ka peidetud kategooriaid ja mustandeid (dokumendi lehel).
class DocumentController extends Controller
{
    // Kõik kategooriad koos dokumentidega või üks kategooria
    public function index(?string $categorySlug = null): View
    {
        $category = null;

        if ($categorySlug) {
            $category = Category::ofType(CategoryType::Document)->where('slug', $categorySlug)->firstOrFail();
            abort_if($category->is_hidden && ! auth()->check(), 404);
        }

        $categories = Category::ofType(CategoryType::Document)
            ->when($category, fn ($query) => $query->whereKey($category->id), fn ($query) => $query->visible())
            ->whereHas('documents', fn ($query) => $query->published())
            // Dokumendid tähestikulises järjestuses (loendis rühmitatakse algustähe järgi)
            ->with(['documents' => fn ($query) => $query->published()->orderBy('title')
                ->select(['id', 'category_id', 'title', 'slug', 'summary'])])
            ->ordered()
            ->get();

        return view('documents.index', [
            'categories' => $categories,
            'category' => $category,
            // Salmiriba: dokumentide jaotise salm (sama kõigis dokumentide kategooriates)
            'verseBar' => Verse::pick(VerseSection::Document),
        ]);
    }

    public function show(Document $document): View
    {
        $document->load(['category:id,name,slug,is_hidden', 'links', 'chapters', 'authors']);

        // Mustandit või peidetud kategooria dokumenti näeb ainult sisselogitud administraator (eelvaade)
        abort_unless($document->isPubliclyVisible() || auth()->check(), 404);

        return view('documents.show', ['document' => $document]);
    }
}
