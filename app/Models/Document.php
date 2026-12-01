<?php

namespace App\Models;

use App\Support\Slug;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id', 'title', 'slug', 'header_image', 'summary',
    'body', 'keywords', 'sort_order', 'is_published',
])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Lühinimi genereeritakse pealkirjast, kui seda pole sisestatud
        static::saving(function (Document $document) {
            if (blank($document->slug)) {
                $document->slug = Slug::unique(static::class, $document->title, $document->id);
            }
        });

        // Kustutamisel eemaldatakse päise pilt ja viited (koos failidega)
        static::deleting(function (Document $document) {
            if ($document->header_image) {
                Storage::disk('public')->delete($document->header_image);
            }

            $document->links()->get()->each->delete();
            $document->authors()->detach();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Peatükid (nt jutlused), käsitsi järjestuses
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('sort_order')->orderBy('id');
    }

    // Esimene PDF-viide (peatükkide leheküljelingid viitavad sellele); eeldab, et viited on laaditud
    public function firstPdfLink(): ?Link
    {
        return $this->links->first(fn (Link $link) => $link->isFile());
    }

    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable')->orderBy('sort_order')->orderBy('id');
    }

    // Autorid koos rolliga (pivot->role: App\Enums\AuthorRole)
    public function authors(): MorphToMany
    {
        return $this->morphToMany(Author::class, 'authorable')
            ->withPivot('id', 'role', 'sort_order')
            ->orderByPivot('sort_order');
    }

    // Päise pildi avalik URL või null
    public function headerImageUrl(): ?string
    {
        return $this->header_image ? Storage::disk('public')->url($this->header_image) : null;
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    // Avalikul poolel nähtav: avaldatud ja kategooria ei ole peidetud
    #[Scope]
    protected function publiclyVisible(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereHas('category', fn (Builder $query) => $query->where('is_hidden', false));
    }

    public function isPubliclyVisible(): bool
    {
        return $this->is_published && ! $this->category?->is_hidden;
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
