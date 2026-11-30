<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\Document;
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
}
