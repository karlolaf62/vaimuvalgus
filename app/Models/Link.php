<?php

namespace App\Models;

use App\Enums\LinkType;
use Database\Factories\LinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['label', 'type', 'url', 'file_path', 'original_filename', 'sort_order'])]
class Link extends Model
{
    /** @use HasFactory<LinkFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => LinkType::class,
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Viite kustutamisel kustutatakse ka serveris olev fail
        static::deleting(function (Link $link) {
            if ($link->file_path) {
                Storage::disk('public')->delete($link->file_path);
            }
        });
    }

    // Dokument või muusikapala, millega viide on seotud
    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isFile(): bool
    {
        return $this->type === LinkType::File;
    }

    // Aadress, kuhu viide avalikul poolel suunab
    public function href(): ?string
    {
        if ($this->isFile()) {
            return $this->file_path ? Storage::disk('public')->url($this->file_path) : null;
        }

        return $this->url;
    }
}
