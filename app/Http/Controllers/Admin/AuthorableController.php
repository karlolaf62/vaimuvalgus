<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AuthorRole;
use App\Http\Controllers\Controller;
use App\Models\Authorable;
use App\Models\Document;
use App\Support\Ordering;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Autorite sidumine laulu või dokumendiga muutmislehel
class AuthorableController extends Controller
{
    public function store(Request $request, string $authorableType, int $authorableId): RedirectResponse
    {
        $authorable = $this->findAuthorable($authorableType, $authorableId);
        $roles = static::rolesFor($authorable);

        $validated = $request->validateWithBag('authorable', [
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'role' => ['required', Rule::in(array_map(fn (AuthorRole $role) => $role->value, $roles))],
        ], [
            'author_id.required' => 'Vali autor.',
        ]);

        $siblings = Authorable::where('authorable_type', $authorableType)->where('authorable_id', $authorableId);

        // Sama autor samas rollis vaid korra
        if ((clone $siblings)->where('author_id', $validated['author_id'])->where('role', $validated['role'])->exists()) {
            return back()->withFragment('authors')
                ->withErrors(['author_id' => 'See autor on selles rollis juba lisatud.'], 'authorable');
        }

        $authorable->authors()->attach($validated['author_id'], [
            'role' => $validated['role'],
            'sort_order' => Ordering::next($siblings),
        ]);

        return back()->withFragment('authors')->with('status', 'Autor on lisatud.');
    }

    public function destroy(Authorable $authorable): RedirectResponse
    {
        $authorable->delete();

        return back()->withFragment('authors')->with('status', 'Autori seos on eemaldatud.');
    }

    public function move(Authorable $authorable, string $direction): RedirectResponse
    {
        $siblings = Authorable::where('authorable_type', $authorable->authorable_type)
            ->where('authorable_id', $authorable->authorable_id);
        Ordering::move($authorable, $siblings, $direction);

        return back()->withFragment('authors');
    }

    /**
     * Rollid, mida antud kirje juures saab valida.
     *
     * @return array<int, AuthorRole>
     */
    public static function rolesFor(Model $authorable): array
    {
        return $authorable instanceof Document ? AuthorRole::forDocuments() : AuthorRole::forSongs();
    }

    // Dokument või muusikapala morph map'i nime ('document' / 'song') järgi
    private function findAuthorable(string $type, int $id): Model
    {
        $class = Relation::getMorphedModel($type);
        abort_unless($class, 404);

        return $class::findOrFail($id);
    }
}
