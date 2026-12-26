<?php

namespace App\Models;

use Database\Factories\ChapterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

// Dokumendi peatükk (nt üks jutlus aastakogumiku PDF-is).
// Täistekst (body, search_text) tuleb Wordi impordist (python/tark_sql.py) või halduse muutmislehelt
// (Admin\ChapterTextController), mis selle puhastab; seetõttu pole need väljad otse täidetavad.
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
            'has_text' => 'boolean',
            'text_edited_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    // Loendite jaoks: kõik väljad peale pikkade tekstide; has_text näitab, kas täistekst on olemas
    #[Scope]
    protected function withoutText(Builder $query): void
    {
        $query->select([
            'id', 'document_id', 'sort_order', 'title', 'bible_passage',
            'date', 'description', 'pdf_page', 'text_edited_at', 'created_at', 'updated_at',
        ])->selectRaw('body is not null as has_text');
    }

    // Aadressi osa kujul {id}-{pealkiri}, nt "57-armu-kallis-hind" (id on vajalik, sest pealkirjad korduvad)
    public function urlKey(): string
    {
        return rtrim($this->id.'-'.Str::slug($this->title), '-');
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
