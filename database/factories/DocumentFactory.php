<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory()->document(),
            'title' => rtrim(fake()->sentence(4), '.'),
            'summary' => fake()->paragraph(),
            'body' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'keywords' => implode(', ', fake()->words(4)),
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    // Avaldamata dokument (mustand)
    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
