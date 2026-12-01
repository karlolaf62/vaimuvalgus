<?php

namespace App\Models;

use App\Support\AuthorPhoto;
use App\Support\Slug;
use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name', 'sort_name', 'slug', 'photo', 'photo_credit',
    'born', 'died', 'occupation', 'summary', 'biography',
    'keywords', 'is_published',
])]
class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Author $author) {
            // Lühinimi genereeritakse nimest, kui seda pole sisestatud
            if (blank($author->slug)) {
                $author->slug = Slug::unique(static::class, $author->name, $author->id);
            }

            // Järjestusnimi on vaikimisi sama mis kuvatav nimi
            if (blank($author->sort_name)) {
                $author->sort_name = $author->name;
            }
        });

        // Kustutamisel eemaldatakse portree ja viited (koos failidega); seosed kustuvad andmebaasis
        static::deleting(function (Author $author) {
            AuthorPhoto::delete($author->photo);

            $author->links()->get()->each->delete();
        });
    }

    // Laulud, kus autor on sõnade/viisi autor või tõlkija
    public function songs(): MorphToMany
    {
        return $this->morphedByMany(Song::class, 'authorable')
            ->withPivot('role', 'sort_order');
    }

    // Dokumendid, kus autor on autor, tõlkija või koostaja
    public function documents(): MorphToMany
    {
        return $this->morphedByMany(Document::class, 'authorable')
            ->withPivot('role', 'sort_order');
    }

    // Veebilingid (nt Wikipedia, kodulehekülg) ja failid
    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable')->orderBy('sort_order')->orderBy('id');
    }

    // Portree avalik URL või null
    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    // Eluaastad kuvamiseks, nt "10.11.1483 – 18.02.1546"; null, kui kumbki pole teada
    public function lifespan(): ?string
    {
        if (blank($this->born) && blank($this->died)) {
            return null;
        }

        return trim(($this->born ?? '?').' – '.($this->died ?? ''));
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    // Tähestikuline järjestus perekonnanime järgi (MariaDB-s eesti collation'iga)
    #[Scope]
    protected function alphabetical(Builder $query): void
    {
        $query->orderBy('sort_name')->orderBy('id');
    }
}
