<?php

namespace App\Http\Requests\Admin;

use App\Enums\VerseSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Salmi lisamise ja muutmise valideerimine
class VerseRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ligipääsu kontrollib marsruudi 'auth' middleware
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'text' => trim((string) $this->input('text')),
            'is_pinned' => $this->boolean('is_pinned'),
        ]);
    }

    public function rules(): array
    {
        return [
            'section' => ['required', Rule::enum(VerseSection::class)],
            'text' => ['required', 'string', 'max:500'],
            'is_pinned' => ['boolean'],
        ];
    }
}
