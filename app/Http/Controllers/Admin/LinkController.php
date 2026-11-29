<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LinkType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LinkRequest;
use App\Models\Link;
use App\Support\ChunkedUpload;
use App\Support\Ordering;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// Viidete (URL / PDF) haldus dokumendi või muusikapala muutmislehel
class LinkController extends Controller
{
    public function store(LinkRequest $request, string $linkableType, int $linkableId): RedirectResponse
    {
        $linkable = $this->findLinkable($linkableType, $linkableId);
        $type = $request->enum('type', LinkType::class);

        $data = [
            'label' => $request->validated('label'),
            'type' => $type,
            'sort_order' => Ordering::next($linkable->links()->getQuery()),
        ];

        if ($type === LinkType::File && $request->filled('upload_id')) {
            // Tükkidena üles laaditud suur fail
            $upload = ChunkedUpload::claim($request->user()->id, $request->validated('upload_id'));
            $data['file_path'] = $upload['path'];
            $data['original_filename'] = $upload['name'];
        } elseif ($type === LinkType::File) {
            // Väike fail otse vormiga
            $file = $request->file('file');
            $data['file_path'] = $file->store('links', 'public');
            $data['original_filename'] = mb_substr($file->getClientOriginalName(), 0, 255);
        } else {
            $data['url'] = $request->validated('url');
        }

        $linkable->links()->create($data);

        return back()->withFragment('links')->with('status', 'Viide on lisatud.');
    }

    // Viite nimetuse muutmine
    public function update(Request $request, Link $link): RedirectResponse
    {
        $validated = $request->validateWithBag('link'.$link->id, [
            'label' => ['required', 'string', 'max:255'],
        ]);

        $link->update($validated);

        return back()->withFragment('links')->with('status', 'Viide on salvestatud.');
    }

    public function destroy(Link $link): RedirectResponse
    {
        // Fail kustutatakse mudeli 'deleting' sündmuses
        $link->delete();

        return back()->withFragment('links')->with('status', 'Viide on kustutatud.');
    }

    public function move(Link $link, string $direction): RedirectResponse
    {
        $siblings = Link::where('linkable_type', $link->linkable_type)->where('linkable_id', $link->linkable_id);
        Ordering::move($link, $siblings, $direction);

        return back()->withFragment('links');
    }

    // Dokument või muusikapala morph map'i nime ('document' / 'song') järgi
    private function findLinkable(string $type, int $id): Model
    {
        $class = Relation::getMorphedModel($type);
        abort_unless($class, 404);

        return $class::findOrFail($id);
    }
}
