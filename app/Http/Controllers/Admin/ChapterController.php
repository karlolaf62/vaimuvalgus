<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChapterRequest;
use App\Models\Chapter;
use App\Models\Document;
use App\Support\ChapterImport;
use App\Support\Ordering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Dokumendi peatükkide (jutluste) haldus dokumendi muutmislehel
class ChapterController extends Controller
{
    public function store(ChapterRequest $request, Document $document): RedirectResponse
    {
        $document->chapters()->create($request->chapterData() + [
            'sort_order' => Ordering::next($document->chapters()->getQuery()),
        ]);

        return $this->backToChapters('Peatükk on lisatud.');
    }

    public function update(ChapterRequest $request, Chapter $chapter): RedirectResponse
    {
        $chapter->update($request->chapterData());

        return $this->backToChapters('Peatükk on salvestatud.');
    }

    public function destroy(Chapter $chapter): RedirectResponse
    {
        $chapter->delete();

        return $this->backToChapters('Peatükk on kustutatud.');
    }

    public function move(Chapter $chapter, string $direction): RedirectResponse
    {
        Ordering::move($chapter, Chapter::where('document_id', $chapter->document_id), $direction);

        return back()->withFragment('chapters');
    }

    // Mitme peatüki lisamine kleebitud loendist (vorming: App\Support\ChapterImport)
    public function bulk(Request $request, Document $document): RedirectResponse
    {
        $request->validateWithBag('chapterBulk', [
            'lines' => ['required', 'string', 'max:500000'],
        ], [], ['lines' => 'loend']);

        $result = ChapterImport::parse($request->input('lines'));

        // Vigade korral ei lisata midagi, et loendit saaks parandada ja uuesti saata
        if ($result['errors']) {
            return back()
                ->withFragment('chapters')
                ->withInput()
                ->withErrors(['lines' => $result['errors']], 'chapterBulk');
        }

        DB::transaction(function () use ($document, $result) {
            $order = Ordering::next($document->chapters()->getQuery());

            foreach ($result['chapters'] as $chapter) {
                $document->chapters()->create($chapter + ['sort_order' => $order++]);
            }
        });

        return $this->backToChapters(count($result['chapters']).' peatükki on lisatud.');
    }

    private function backToChapters(string $status): RedirectResponse
    {
        return back()->withFragment('chapters')->with('status', $status);
    }
}
