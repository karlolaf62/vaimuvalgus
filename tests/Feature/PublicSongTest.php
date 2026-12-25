<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSongTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_published_songs_grouped_by_letter(): void
    {
        Song::factory()->create(['title' => 'Õhtulaul']);
        Song::factory()->create(['title' => 'Aamen']);
        Song::factory()->draft()->create(['title' => 'Salajane mustand']);

        $this->get('/laulud')
            ->assertOk()
            ->assertSee('Aamen')
            ->assertSee('Õhtulaul')
            ->assertSee('Õ')
            ->assertDontSee('Salajane mustand');
    }

    public function test_category_page_shows_only_its_songs(): void
    {
        $christmas = Category::factory()->song()->create(['name' => 'Jõululaulud', 'slug' => 'joululaulud']);
        Song::factory()->for($christmas)->create(['title' => 'Püha öö']);
        Song::factory()->create(['title' => 'Muu laul']);

        $this->get('/laulud/joululaulud')
            ->assertOk()
            ->assertSee('Jõululaulud')
            ->assertSee('Püha öö')
            ->assertDontSee('Muu laul');
    }

    public function test_document_category_slug_is_not_a_song_category(): void
    {
        Category::factory()->document()->create(['slug' => 'artiklid']);

        $this->get('/laulud/artiklid')->assertNotFound();
    }

    public function test_search_finds_by_title_and_number(): void
    {
        Song::factory()->create(['title' => 'Issand on mu karjane', 'source_number' => '23']);
        Song::factory()->create(['title' => 'Teine']);

        $this->get('/laulud?q=karjane')->assertSee('Issand on mu karjane')->assertDontSee('Teine');
        $this->get('/laulud?q=23')->assertSee('Issand on mu karjane')->assertDontSee('Teine');
    }

    public function test_song_page_renders_chords_above_words(): void
    {
        $song = Song::factory()->create([
            'title' => 'Näidislaul',
            'slug' => 'naidislaul',
            'music_key' => 'G',
            'lyrics' => '<section class="song-part" data-part="verse"><p><span class="chord" data-chord="G">G</span>Issand</p></section>',
            'lyrics_author' => 'Sõnade Autor',
        ]);
        Link::factory()->for($song, 'linkable')->create(['label' => 'Noodid']);

        $this->get('/laul/naidislaul')
            ->assertOk()
            ->assertSee('Näidislaul')
            ->assertSee('<span class="cw"><span class="c" data-chord="G">G</span>Issand</span>', false)
            ->assertSee('data-key="G"', false)
            ->assertSee('Sõnad: Sõnade Autor')
            ->assertSee('Noodid')
            ->assertSee('build/js/song.js', false);
    }

    public function test_song_page_has_transpose_dialog(): void
    {
        Song::factory()->create(['slug' => 'helistikuga', 'music_key' => 'Em']);
        Song::factory()->create(['slug' => 'helistikuta', 'music_key' => null]);

        $this->get('/laul/helistikuga')
            ->assertOk()
            ->assertSee('id="transpose-modal"', false)
            ->assertSee('<span data-transpose-label>Em</span>', false)
            ->assertDontSee('Laulu helistik pole märgitud');

        $this->get('/laul/helistikuta')
            ->assertOk()
            ->assertSee('<span data-transpose-label>0</span>', false)
            ->assertSee('Laulu helistik pole märgitud');
    }

    public function test_draft_song_is_hidden_from_guests_but_visible_to_admin(): void
    {
        Song::factory()->draft()->create(['slug' => 'mustand']);

        $this->get('/laul/mustand')->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get('/laul/mustand')
            ->assertOk()
            ->assertSee('mustand – avalikult nähtamatu');
    }

    public function test_hidden_category_and_its_songs_are_hidden_from_guests(): void
    {
        $hidden = Category::factory()->song()->create(['name' => 'Ettevalmistamisel', 'slug' => 'ettevalmistamisel', 'is_hidden' => true]);
        Song::factory()->for($hidden)->create(['title' => 'Peidetud laul', 'slug' => 'peidetud-laul']);
        Song::factory()->create(['title' => 'Nähtav laul']);

        $this->get('/laulud')
            ->assertOk()
            ->assertSee('Nähtav laul')
            ->assertDontSee('Peidetud laul')
            ->assertDontSee('Ettevalmistamisel');

        $this->get('/laulud/ettevalmistamisel')->assertNotFound();
        $this->get('/laul/peidetud-laul')->assertNotFound();
        $this->get('/laulud?q=Peidetud')->assertDontSee('Peidetud laul');
    }

    public function test_admin_can_preview_hidden_category(): void
    {
        $hidden = Category::factory()->song()->create(['slug' => 'ettevalmistamisel', 'is_hidden' => true]);
        Song::factory()->for($hidden)->create(['title' => 'Peidetud laul', 'slug' => 'peidetud-laul']);

        $this->actingAs(User::factory()->create());

        $this->get('/laulud/ettevalmistamisel')
            ->assertOk()
            ->assertSee('Peidetud laul')
            ->assertSee('peidetud – avalikult nähtamatu');

        $this->get('/laul/peidetud-laul')
            ->assertOk()
            ->assertSee('peidetud kategoorias – avalikult nähtamatu');
    }

    public function test_full_chorus_option_is_shown_only_for_songs_with_chorus_refs(): void
    {
        Song::factory()->create([
            'slug' => 'viitega',
            'lyrics' => '<section class="song-part" data-part="chorus"><p>Refrään</p></section><section class="song-part" data-part="verse"><p>Salm</p></section><p class="song-ref" data-ref="chorus"></p>',
        ]);
        Song::factory()->create([
            'slug' => 'viiteta',
            'lyrics' => '<section class="song-part" data-part="verse"><p>Salm</p></section>',
        ]);

        $this->get('/laul/viitega')->assertOk()->assertSee('data-action="full-chorus"', false);
        $this->get('/laul/viiteta')->assertOk()->assertDontSee('data-action="full-chorus"', false);
    }

    public function test_unknown_song_returns_404(): void
    {
        $this->get('/laul/olematu')->assertNotFound();
    }
}
