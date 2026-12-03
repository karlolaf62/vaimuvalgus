<?php

namespace Database\Factories;

use App\Enums\VerseSection;
use App\Models\Verse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Verse>
 */
class VerseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'section' => VerseSection::General,
            'text' => fake()->unique()->sentence(10),
            'is_pinned' => false,
        ];
    }

    // Salm kindlas jaotises
    public function section(VerseSection $section): static
    {
        return $this->state(fn () => ['section' => $section]);
    }

    // Püsiv salm
    public function pinned(): static
    {
        return $this->state(fn () => ['is_pinned' => true]);
    }
}
