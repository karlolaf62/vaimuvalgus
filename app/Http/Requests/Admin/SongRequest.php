<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use App\Support\Chord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Muusikapala lisamise ja muutmise valideerimine
class SongRequest extends FormRequest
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
            'category_id' => $this->filled('category_id') ? $this->input('category_id') : null,
            'music_key' => $this->filled('music_key') ? trim((string) $this->input('music_key')) : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        return [
            // Kategooria on valikuline, kuid peab olema laulude liiki
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('type', CategoryType::Song->value),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:'.CategoryRequest::SLUG_PATTERN,
                Rule::unique('songs', 'slug')->ignore($this->route('song')),
            ],
            'lyrics' => ['required', 'string', 'max:1000000'],

            // Metaandmed
            'music_key' => ['nullable', 'string', 'max:10', 'regex:'.Chord::KEY_PATTERN],
            'capo' => ['nullable', 'integer', 'min:0', 'max:12'],
            'lyrics_author' => ['nullable', 'string', 'max:255'],
            'music_author' => ['nullable', 'string', 'max:255'],
            'translator' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'source_number' => ['nullable', 'string', 'max:20'],
            'scroll_speed' => ['nullable', 'integer', 'min:1', 'max:10'],

            'keywords' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'URL-i lühinimi võib sisaldada ainult väiketähti (a–z), numbreid ja sidekriipse.',
            'category_id.exists' => 'Valitud kategooria ei ole laulude kategooria.',
            'music_key.regex' => 'Helistik peab olema kujul G, Em, F#m või Bb (inglise noodinimed, B = si).',
        ];
    }
}
