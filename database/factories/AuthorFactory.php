<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $born = fake()->numberBetween(1500, 1950);

        return [
            'name' => $firstName.' '.$lastName,
            'sort_name' => $lastName.', '.$firstName,
            'born' => (string) $born,
            'died' => (string) ($born + fake()->numberBetween(30, 90)),
            'occupation' => fake()->randomElement(['kirikuõpetaja', 'laulukirjutaja', 'tõlkija', 'helilooja']),
            'summary' => fake()->sentence(12),
            'biography' => '<p>'.fake()->paragraph(5).'</p>',
            'is_published' => true,
        ];
    }

    // Avaldamata autor (mustand)
    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
