<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Song;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Song>
 */
class SongFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => null,
            'title' => rtrim(fake()->sentence(3), '.'),
            'lyrics' => static::sampleLyrics(),
            'music_key' => fake()->randomElement(['C', 'D', 'E', 'G', 'A', 'Am', 'Em']),
            'lyrics_author' => fake()->name(),
            'music_author' => fake()->name(),
            'is_published' => true,
        ];
    }

    // Laul koos kategooriaga
    public function withCategory(): static
    {
        return $this->state(fn () => ['category_id' => Category::factory()->song()]);
    }

    // Avaldamata laul (mustand)
    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    // Näidissõnad akordide, salmi, refrääni ja refrääni viitega (vorming: lyrics-editor.md)
    public static function sampleLyrics(): string
    {
        return <<<'HTML'
<section class="song-part" data-part="verse">
<p><span class="chord" data-chord="G">G</span>Esimene salm, <span class="chord" data-chord="D/F#">D/F#</span>esimene rida,</p>
<p><span class="chord" data-chord="Em">Em</span>teine rida <span class="chord" data-chord="C">C</span>siin.</p>
</section>
<section class="song-part" data-part="chorus">
<p><span class="chord" data-chord="C">C</span>See on refrään, <span class="chord" data-chord="G">G</span>lauldakse koos,</p>
<p><span class="chord" data-chord="Am7">Am7</span>lõpeb <span class="chord" data-chord="D">D</span>siin.</p>
</section>
<section class="song-part" data-part="verse">
<p><span class="chord" data-chord="G">G</span>Teine salm, <span class="chord" data-chord="D/F#">D/F#</span>esimene rida,</p>
<p><span class="chord" data-chord="Em">Em</span>teine rida <span class="chord" data-chord="C">C</span>siin.</p>
</section>
<p class="song-ref" data-ref="chorus"></p>
HTML;
    }
}
