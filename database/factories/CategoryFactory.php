<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => CategoryType::Document,
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'sort_order' => 0,
        ];
    }

    // Dokumentide kategooria
    public function document(): static
    {
        return $this->state(fn () => ['type' => CategoryType::Document]);
    }

    // Muusikapalade kategooria
    public function song(): static
    {
        return $this->state(fn () => ['type' => CategoryType::Song]);
    }
}
