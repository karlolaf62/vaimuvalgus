<?php

namespace App\Models;

use App\Enums\CategoryType;
use App\Support\Slug;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['type', 'name', 'slug', 'sort_order', 'is_hidden'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => CategoryType::class,
            'sort_order' => 'integer',
            'is_hidden' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Lühinimi genereeritakse nimest, kui seda pole sisestatud
        static::saving(function (Category $category) {
            if (blank($category->slug)) {
                $category->slug = Slug::unique(
                    static::class,
                    $category->name,
                    $category->id,
                    ['type' => $category->type]
                );
            }
        });
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }

    // Kas kategoorias on sisu (siis kustutada ei saa)
    public function hasContent(): bool
    {
        return $this->documents()->exists() || $this->songs()->exists();
    }

    #[Scope]
    protected function ofType(Builder $query, CategoryType $type): void
    {
        $query->where('type', $type);
    }

    // Avalikul poolel nähtavad kategooriad
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_hidden', false);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }
}
