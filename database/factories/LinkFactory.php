<?php

namespace Database\Factories;

use App\Enums\LinkType;
use App\Models\Document;
use App\Models\Link;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'linkable_type' => 'document',
            'linkable_id' => Document::factory(),
            'label' => ucfirst(fake()->words(3, true)),
            'type' => LinkType::Url,
            'url' => fake()->url(),
            'sort_order' => 0,
        ];
    }

    // Viide serveris olevale PDF-failile
    public function file(string $path = 'links/naidis.pdf'): static
    {
        return $this->state(fn () => [
            'type' => LinkType::File,
            'url' => null,
            'file_path' => $path,
            'original_filename' => 'naidis.pdf',
        ]);
    }
}
