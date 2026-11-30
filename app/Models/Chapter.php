<?php

namespace App\Models;

use Database\Factories\ChapterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Dokumendi peatükk (nt üks jutlus aastakogumiku PDF-is)
#[Fillable(['sort_order', 'title', 'bible_passage', 'date', 'description', 'pdf_page'])]
class Chapter extends Model
{
    /** @use HasFactory<ChapterFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'date' => 'date',
            'pdf_page' => 'integer',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Link PDF-i õigele leheküljele (brauseri PDF-vaatur avab faili sealt).
     * $pdfUrl = dokumendi esimese PDF-viite aadress.
     */
    public function pdfPageUrl(?string $pdfUrl): ?string
    {
        if (! $pdfUrl || ! $this->pdf_page) {
            return null;
        }

        return $pdfUrl.'#page='.$this->pdf_page;
    }
}
