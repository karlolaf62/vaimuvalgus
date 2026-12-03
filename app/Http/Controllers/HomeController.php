<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Enums\VerseSection;
use App\Models\Category;
use App\Models\Document;
use App\Models\Verse;
use Illuminate\View\View;

// Avaleht: viimati lisatud dokumendid ning dokumentide ja laulude kategooriad
class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'latestDocuments' => Document::publiclyVisible()
                ->with('category:id,name,slug')
                ->latest()
                ->limit(6)
                ->get(['id', 'category_id', 'title', 'slug', 'summary', 'header_image', 'created_at']),

            // Ainult kategooriad, milles on avaldatud sisu
            'documentCategories' => Category::ofType(CategoryType::Document)
                ->visible()
                ->whereHas('documents', fn ($query) => $query->published())
                ->ordered()
                ->get(['id', 'name', 'slug']),

            'songCategories' => Category::ofType(CategoryType::Song)
                ->visible()
                ->whereHas('songs', fn ($query) => $query->published())
                ->ordered()
                ->get(['id', 'name', 'slug']),

            // Salmiriba: üldine salm
            'verseBar' => Verse::pick(VerseSection::General),
        ]);
    }
}
