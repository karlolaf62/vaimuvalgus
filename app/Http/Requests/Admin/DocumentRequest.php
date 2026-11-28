<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Dokumendi lisamise ja muutmise valideerimine
class DocumentRequest extends FormRequest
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
            'remove_header_image' => $this->boolean('remove_header_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            // Dokumendi kategooria peab olema dokumentide liiki
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('type', CategoryType::Document->value),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:'.CategoryRequest::SLUG_PATTERN,
                Rule::unique('documents', 'slug')->ignore($this->route('document')),
            ],
            'summary' => ['nullable', 'string', 'max:2000'],
            'body' => ['required', 'string', 'max:2000000'],
            'keywords' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['boolean'],
            // Päise pilt: max 8 MB, kärbitakse ja vähendatakse salvestamisel
            'header_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'remove_header_image' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'URL-i lühinimi võib sisaldada ainult väiketähti (a–z), numbreid ja sidekriipse.',
            'category_id.exists' => 'Valitud kategooria ei ole dokumentide kategooria.',
        ];
    }
}
