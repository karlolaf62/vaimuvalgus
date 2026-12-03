<?php

namespace App\Models;

use App\Enums\LinkType;
use App\Support\LinkIcon;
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
        // Ikoon määratakse igal salvestamisel aadressi või faili järgi (App\Support\LinkIcon)
        static::saving(function (Link $link) {
            $link->icon = LinkIcon::detect($link);
        });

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

    // Bootstrap Icons klass, nt 'bi-youtube'; vanadel, veel salvestamata ikooniga viidetel tuvastatakse kohe
    public function iconClass(): string
    {
        return 'bi-'.($this->icon ?: LinkIcon::detect($this));
    }

    public function isFile(): bool
    {
        return $this->type === LinkType::File;
    }

    // Faili suurus baitides (ainult failiviidetel, kui fail on olemas)
    public function fileSize(): ?int
    {
        if (! $this->isFile() || ! $this->file_path || ! Storage::disk('public')->exists($this->file_path)) {
            return null;
        }

        return Storage::disk('public')->size($this->file_path);
    }

    // Faili suurus loetaval kujul, nt "230 MB", "1,5 MB", "340 KB" (ilma intl laienduseta)
    public function fileSizeLabel(): ?string
    {
        $bytes = $this->fileSize();

        if ($bytes === null) {
            return null;
        }

        if ($bytes >= 1024 ** 3) {
            return number_format($bytes / 1024 ** 3, 1, ',', ' ').' GB';
        }

        if ($bytes >= 1024 ** 2) {
            $mb = $bytes / 1024 ** 2;

            return number_format($mb, $mb >= 10 ? 0 : 1, ',', ' ').' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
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
