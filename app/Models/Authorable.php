<?php

namespace App\Models;

use App\Enums\AuthorRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

// Autori seos laulu või dokumendiga (vahetabel 'authorables'); eraldi mudel lihtsustab kustutamist ja järjestamist
#[Fillable(['author_id', 'role', 'sort_order'])]
class Authorable extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'role' => AuthorRole::class,
            'sort_order' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Laul või dokument, millega autor on seotud
    public function authorable(): MorphTo
    {
        return $this->morphTo();
    }
}
