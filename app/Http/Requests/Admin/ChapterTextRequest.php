<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// Peatüki (jutluse) kõigi andmete ja täisteksti muutmine eraldi lehel
class ChapterTextRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'bible_passage' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'pdf_page' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:1000000'],
            'protect_text' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'bible_passage' => 'kirjakoht',
            'date' => 'kuupäev',
            'pdf_page' => 'lehekülg',
            'description' => 'kirjeldus',
            'protect_text' => 'teksti kaitse',
        ];
    }
}
