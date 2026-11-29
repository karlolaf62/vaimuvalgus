<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

// Kategooria lisamise ja muutmise valideerimine
class CategoryRequest extends FormRequest
{
    // Lubatud lühinime vorming: väiketähed, numbrid ja sidekriipsud (nt 'joulu-laulud')
    public const SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public function authorize(): bool
    {
        // Ligipääsu kontrollib marsruudi 'auth' middleware
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? mb_strtolower(trim((string) $this->input('slug'))) : null,
            'sort_order' => $this->filled('sort_order') ? $this->input('sort_order') : 0,
            'is_hidden' => $this->boolean('is_hidden'),
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(CategoryType::class)],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:170',
                'regex:'.self::SLUG_PATTERN,
                // Lühinimi on unikaalne ühe liigi piires
                Rule::unique('categories', 'slug')
                    ->where('type', $this->input('type'))
                    ->ignore($this->route('category')),
            ],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
            'is_hidden' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $category = $this->route('category');

                // Sisuga kategooria liiki muuta ei saa (dokumendid/laulud jääksid vale liigi alla)
                if ($category instanceof Category
                    && $this->input('type') !== $category->type->value
                    && $category->hasContent()) {
                    $validator->errors()->add('type', 'Liiki ei saa muuta, sest kategoorias on sisu.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'URL-i lühinimi võib sisaldada ainult väiketähti (a–z), numbreid ja sidekriipse.',
        ];
    }
}
