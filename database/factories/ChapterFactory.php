<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\Document;
use App\Support\ChapterSearch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chapter>
 */
class ChapterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'document_id' => Document::factory(),
            'sort_order' => 1,
            'title' => rtrim(fake()->sentence(4), '.'),
            'bible_passage' => null,
            'date' => null,
            'description' => fake()->sentence(12),
            'pdf_page' => null,
        ];
    }

    // Täistekstiga peatükk; $lemmas = algvormid koos vormidega, nt 'käsi:käe'
    public function withText(string $body, string $lemmas = ''): static
    {
        return $this->state(fn () => [
            'body' => $body,
            'search_text' => str_replace(' |  ', ' | '.$lemmas.' ', ChapterSearch::indexText($body)),
        ]);
    }
}
