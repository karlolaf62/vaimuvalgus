<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\Song;
use App\Models\Verse;
use Illuminate\View\View;

// Administreerimisliidese töölaud
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'Laulude kategooriad' => Category::ofType(CategoryType::Song)->count(),
                'Dokumentide kategooriad' => Category::ofType(CategoryType::Document)->count(),
                'Laulud' => Song::count(),
                'Dokumendid' => Document::count(),
                'Autorid' => Author::count(),
                'Salmid' => Verse::count(),
            ],
            'latestDocuments' => Document::latest('updated_at')->limit(5)->get(['id', 'title', 'is_published', 'updated_at']),
            'latestSongs' => Song::latest('updated_at')->limit(5)->get(['id', 'title', 'is_published', 'updated_at']),
        ]);
    }
}
