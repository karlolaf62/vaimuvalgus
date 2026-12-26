<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChapterTextRequest;
use App\Models\Chapter;
use App\Support\ChapterSearch;
use App\Support\ChapterText;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Peatüki (jutluse) muutmisleht: andmed ja täistekst redaktoriga
class ChapterTextController extends Controller
{
    public function edit(Chapter $chapter): View
    {
        $chapter->load('document');

        // Eelmine ja järgmine peatükk, et korrektuuri saaks teha järjest
        $siblings = $chapter->document->chapters()->withoutText()->get();
        $index = $siblings->search(fn (Chapter $sibling) => $sibling->is($chapter));

        return view('admin.chapters.edit', [
            'chapter' => $chapter,
            'previous' => $siblings->get($index - 1),
            'next' => $siblings->get($index + 1),
        ]);
    }

    public function update(ChapterTextRequest $request, Chapter $chapter): RedirectResponse
    {
        $chapter->fill($request->safe()->except(['body', 'protect_text']));

        // Võrreldakse redaktori kujul, sest salvestamine ise ei tohi teksti muudetuks lugeda
        $body = ChapterText::fromEditor($request->validated('body'));
        $isChanged = $body !== ChapterText::fromEditor(ChapterText::toEditor($chapter->body));

        if ($isChanged) {
            $chapter->forceFill([
                'body' => $body ?: null,
                'search_text' => $body ? ChapterSearch::indexText($body, (string) $chapter->search_text) : null,
            ]);
        }

        // Muudetud tekst on alati impordi eest kaitstud; tühja teksti võib import uuesti täita
        $chapter->text_edited_at = match (true) {
            $body === '' => null,
            $isChanged => now(),
            $request->boolean('protect_text') => $chapter->text_edited_at ?? now(),
            default => null,
        };

        $chapter->save();

        return redirect()
            ->route('admin.chapters.edit', $chapter)
            ->with('status', "Peatükk „{$chapter->title}” on salvestatud.");
    }
}
