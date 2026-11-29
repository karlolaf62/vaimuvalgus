<?php

namespace App\Models;

use App\Support\Slug;
use Database\Factories\SongFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'category_id', 'title', 'slug', 'lyrics',
    'music_key', 'capo', 'lyrics_author', 'music_author', 'translator',
    'source', 'source_number', 'scroll_speed',
    'keywords', 'is_published',
])]
class Song extends Model
{
    /** @use HasFactory<SongFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'capo' => 'integer',
            'scroll_speed' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Lühinimi genereeritakse pealkirjast, kui seda pole sisestatud
        static::saving(function (Song $song) {
            if (blank($song->slug)) {
                $song->slug = Slug::unique(static::class, $song->title, $song->id);
            }
        });

        // Kustutamisel eemaldatakse viited (koos failidega)
        static::deleting(function (Song $song) {
            $song->links()->get()->each->delete();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable')->orderBy('sort_order')->orderBy('id');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    // Avalikul poolel nähtav: avaldatud ja ei ole peidetud kategoorias (kategooriata laul on nähtav)
    #[Scope]
    protected function publiclyVisible(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereDoesntHave('category', fn (Builder $query) => $query->where('is_hidden', true));
    }

    public function isPubliclyVisible(): bool
    {
        return $this->is_published && ! $this->category?->is_hidden;
    }

    // Tähestikuline järjestus (MariaDB-s eesti collation'iga)
    #[Scope]
    protected function alphabetical(Builder $query): void
    {
        $query->orderBy('title');
    }
}
