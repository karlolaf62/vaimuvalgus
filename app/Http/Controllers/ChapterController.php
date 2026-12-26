<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Avalik pool: peatüki (jutluse) täisteksti leht, aadress /jutlus/{id}-{pealkiri}
class ChapterController extends Controller
{
    public function show(string $chapterKey): View|RedirectResponse
    {
        $chapter = Chapter::with(['document.category:id,name,slug,is_hidden', 'document.authors'])
            ->whereNotNull('body')
            ->findOrFail((int) $chapterKey);

        // Mustandi või peidetud kategooria peatükki näeb ainult sisselogitud administraator (eelvaade)
        abort_unless($chapter->document->isPubliclyVisible() || auth()->check(), 404);

        // Vana või vigase pealkirjaga aadress suunatakse õigele
        if ($chapterKey !== $chapter->urlKey()) {
            return redirect()->route('chapters.show', $chapter->urlKey(), 301);
        }

        // Eelmine ja järgmine sama dokumendi tekstiga peatükk
        $siblings = $chapter->document->chapters()->withoutText()->whereNotNull('body')->get();
        $index = $siblings->search(fn (Chapter $sibling) => $sibling->is($chapter));

        return view('chapters.show', [
            'chapter' => $chapter,
            'document' => $chapter->document,
            'previous' => $siblings->get($index - 1),
            'next' => $siblings->get($index + 1),
        ]);
    }
}
