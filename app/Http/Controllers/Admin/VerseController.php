<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerseSection;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerseRequest;
use App\Models\Verse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Salmiriba salmide haldus
class VerseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $section = $request->enum('section', VerseSection::class);

        $verses = Verse::query()
            ->when($search !== '', fn ($query) => $query->where('text', 'like', '%'.$search.'%'))
            ->when($section, fn ($query) => $query->where('section', $section))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.verses.index', [
            'verses' => $verses,
            'filters' => ['q' => $search, 'section' => $section],
        ]);
    }

    public function create(Request $request): View
    {
        // Jaotis eeltäidetakse loendi filtrist (?section=song)
        return view('admin.verses.create', [
            'verse' => new Verse([
                'section' => $request->enum('section', VerseSection::class) ?? VerseSection::General,
                'is_pinned' => false,
            ]),
        ]);
    }

    public function store(VerseRequest $request): RedirectResponse
    {
        $verse = Verse::create($request->validated());

        return redirect()
            ->route('admin.verses.index', ['section' => $verse->section->value])
            ->with('status', 'Salm on lisatud.');
    }

    public function edit(Verse $verse): View
    {
        return view('admin.verses.edit', ['verse' => $verse]);
    }

    public function update(VerseRequest $request, Verse $verse): RedirectResponse
    {
        $verse->update($request->validated());

        return redirect()
            ->route('admin.verses.index', ['section' => $verse->section->value])
            ->with('status', 'Salm on salvestatud.');
    }

    public function destroy(Verse $verse): RedirectResponse
    {
        $verse->delete();

        return redirect()
            ->route('admin.verses.index', ['section' => $verse->section->value])
            ->with('status', 'Salm on kustutatud.');
    }
}
