<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Kategooriate haldus
class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->enum('type', CategoryType::class);

        $categories = Category::query()
            ->withCount(['documents', 'songs'])
            ->when($type, fn ($query) => $query->ofType($type))
            // Laulude kategooriad enne dokumentide omi ('song' > 'document')
            ->orderByDesc('type')
            ->ordered()
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
            'type' => $type,
        ]);
    }

    public function create(Request $request): View
    {
        // Liik eeltäidetakse loendi filtrist (?type=song)
        $category = new Category([
            'type' => $request->enum('type', CategoryType::class) ?? CategoryType::Document,
            'sort_order' => 0,
        ]);

        return view('admin.categories.create', ['category' => $category]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index', ['type' => $category->type->value])
            ->with('status', "Kategooria „{$category->name}” on lisatud.");
    }

    public function edit(Category $category): View
    {
        $documentsCount = $category->documents()->count();
        $songsCount = $category->songs()->count();

        return view('admin.categories.edit', [
            'category' => $category,
            'hasContent' => $documentsCount + $songsCount > 0,
            'documentsCount' => $documentsCount,
            'songsCount' => $songsCount,
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index', ['type' => $category->type->value])
            ->with('status', "Kategooria „{$category->name}” on salvestatud.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->hasContent()) {
            return back()->with('error', "Kategooriat „{$category->name}” ei saa kustutada, sest selles on sisu.");
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index', ['type' => $category->type->value])
            ->with('status', "Kategooria „{$category->name}” on kustutatud.");
    }
}
