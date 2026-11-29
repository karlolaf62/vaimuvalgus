<?php

namespace App\Http\Requests\Admin;

use App\Enums\LinkType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Uue viite (URL või PDF-fail) lisamise valideerimine
class LinkRequest extends FormRequest
{
    // Vead eraldi kotis, et need ei seguneks dokumendi vormi vigadega samal lehel
    protected $errorBag = 'link';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isFile = $this->input('type') === LinkType::File->value;

        return [
            'type' => ['required', Rule::enum(LinkType::class)],
            'label' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'required_if:type,url', 'url:http,https', 'max:2048'],

            // PDF: tavaliselt tükkidena üles laaditud (upload_id, vt App\Support\ChunkedUpload);
            // otse vormiga saatmine on varuvariant väikestele failidele (nt kui JavaScript ei tööta)
            'upload_id' => ['nullable', 'uuid'],
            'file' => [
                'nullable',
                Rule::requiredIf($isFile && ! $this->filled('upload_id')),
                'file',
                'mimes:pdf',
                'max:20480',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'url.required_if' => 'Sisesta veebiaadress.',
            'file.required' => 'Vali PDF-fail.',
        ];
    }
}
