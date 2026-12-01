<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Autori lisamise ja muutmise valideerimine
class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ligipääsu kontrollib marsruudi 'auth' middleware
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? mb_strtolower(trim((string) $this->input('slug'))) : null,
            'is_published' => $this->boolean('is_published'),
            'remove_photo' => $this->boolean('remove_photo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'sort_name' => ['nullable', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:'.CategoryRequest::SLUG_PATTERN,
                Rule::unique('authors', 'slug')->ignore($this->route('author')),
            ],
            'born' => ['nullable', 'string', 'max:150'],
            'died' => ['nullable', 'string', 'max:150'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'biography' => ['nullable', 'string', 'max:2000000'],
            'keywords' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['boolean'],
            // Portree: max 8 MB, kärbitakse ja vähendatakse salvestamisel
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'photo_credit' => ['nullable', 'string', 'max:255'],
            'remove_photo' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'URL-i lühinimi võib sisaldada ainult väiketähti (a–z), numbreid ja sidekriipse.',
        ];
    }
}
