<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// Ühe peatüki lisamise ja muutmise valideerimine.
// Väljad on kujul chapter[title] jne, et need ei läheks segamini dokumendi vormi väljadega samal lehel.
class ChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Muutmisvormi vead peatüki oma kotti, lisamisvormi vead kotti 'chapter'
        $chapter = $this->route('chapter');
        $this->errorBag = $chapter ? 'chapter'.$chapter->id : 'chapter';
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#chapters';
    }

    public function rules(): array
    {
        return [
            'chapter' => ['required', 'array'],
            'chapter.title' => ['required', 'string', 'max:255'],
            'chapter.bible_passage' => ['nullable', 'string', 'max:255'],
            'chapter.date' => ['nullable', 'date'],
            'chapter.description' => ['nullable', 'string', 'max:2000'],
            'chapter.pdf_page' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'chapter.title' => 'pealkiri',
            'chapter.bible_passage' => 'kirjakoht',
            'chapter.date' => 'kuupäev',
            'chapter.description' => 'kirjeldus',
            'chapter.pdf_page' => 'lehekülg',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function chapterData(): array
    {
        $data = $this->validated('chapter');

        // Puuduvad väljad (nt tühjad) salvestatakse tühjana
        return array_merge(array_fill_keys(['bible_passage', 'date', 'description', 'pdf_page'], null), $data);
    }
}
