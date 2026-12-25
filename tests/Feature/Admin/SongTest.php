<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SongTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'category_id' => '',
            'title' => 'Uus laul',
            'lyrics' => '<section class="song-part" data-part="verse"><p><span class="chord" data-chord="G">G</span>Rida</p></section>',
            'music_key' => 'G',
            'capo' => '2',
            'lyrics_author' => 'Sõnade Autor',
            'music_author' => 'Viisi Autor',
            'translator' => '',
            'source' => 'Vaimulikud laulud',
            'source_number' => '123a',
            'scroll_speed' => '3',
            'keywords' => '',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_index_lists_songs_alphabetically_and_filters(): void
    {
        $category = Category::factory()->song()->create();
        Song::factory()->for($category)->create(['title' => 'Teine laul']);
        Song::factory()->create(['title' => 'Esimene laul', 'source_number' => '42']);

        $this->get('/admin/songs')
            ->assertOk()
            ->assertSeeInOrder(['Esimene laul', 'Teine laul']);

        $this->get('/admin/songs?category=none')
            ->assertOk()
            ->assertSee('Esimene laul')
            ->assertDontSee('Teine laul');

        $this->get("/admin/songs?category={$category->id}")
            ->assertOk()
            ->assertSee('Teine laul')
            ->assertDontSee('Esimene laul');

        // Otsing numbri järgi laulikus
        $this->get('/admin/songs?q=42')
            ->assertOk()
            ->assertSee('Esimene laul')
            ->assertDontSee('Teine laul');
    }

    public function test_create_page_loads_lyrics_editor(): void
    {
        $this->get('/admin/songs/create')
            ->assertOk()
            ->assertSee('data-editor="lyrics"', false)
            ->assertSee('vendor/tinymce/tinymce.min.js', false);
    }

    public function test_song_can_be_created_without_category(): void
    {
        $this->post('/admin/songs', $this->validData())
            ->assertSessionHasNoErrors();

        $song = Song::sole();
        $this->assertNull($song->category_id);
        $this->assertSame('uus-laul', $song->slug);
        $this->assertSame('G', $song->music_key);
        $this->assertSame(2, $song->capo);
        $this->assertSame('123a', $song->source_number);
        $this->assertNull($song->translator);
        $this->assertTrue($song->is_published);
        $this->assertStringContainsString('data-chord="G"', $song->lyrics);
    }

    public function test_lyrics_are_cleaned(): void
    {
        $this->post('/admin/songs', $this->validData([
            'lyrics' => '<p>Rida<script>alert(1)</script></p><p><span class="chord" data-chord="H">H</span>vale akord</p>',
        ]));

        $lyrics = Song::sole()->lyrics;
        $this->assertStringNotContainsString('script', $lyrics);
        $this->assertStringNotContainsString('data-chord="H"', $lyrics);
        $this->assertStringContainsString('vale akord', $lyrics);
    }

    public function test_category_must_be_song_category(): void
    {
        $documentCategory = Category::factory()->document()->create();

        $this->post('/admin/songs', $this->validData(['category_id' => $documentCategory->id]))
            ->assertSessionHasErrors(['category_id' => 'Valitud kategooria ei ole laulude kategooria.']);
    }

    public function test_metadata_is_validated(): void
    {
        $this->post('/admin/songs', $this->validData([
            'music_key' => 'H',
            'capo' => '13',
            'scroll_speed' => '0',
        ]))->assertSessionHasErrors(['music_key', 'capo', 'scroll_speed']);

        $this->assertDatabaseCount('songs', 0);
    }

    public function test_song_can_be_updated(): void
    {
        $category = Category::factory()->song()->create();
        $song = Song::factory()->create(['title' => 'Vana']);

        $this->put("/admin/songs/{$song->id}", $this->validData([
            'title' => 'Uus pealkiri',
            'category_id' => $category->id,
            'music_key' => 'F#m',
        ]))->assertRedirect("/admin/songs/{$song->id}/edit");

        $song->refresh();
        $this->assertSame('Uus pealkiri', $song->title);
        $this->assertSame($category->id, $song->category_id);
        $this->assertSame('F#m', $song->music_key);
    }

    public function test_transposed_song_is_saved_with_new_key(): void
    {
        $song = Song::factory()->create(['music_key' => 'G']);

        // Redaktor saadab juba transponeeritud akordid ja helistiku (G → Cb)
        $this->put("/admin/songs/{$song->id}", $this->validData([
            'lyrics' => '<p><span class="chord" data-chord="Cb" contenteditable="false">Cb</span>Rida <span class="chord" data-chord="Gb/Bb" contenteditable="false">Gb/Bb</span>kaks</p>',
            'music_key' => 'Cb',
        ]))->assertSessionHasNoErrors();

        $song->refresh();
        $this->assertSame('Cb', $song->music_key);
        $this->assertStringContainsString('data-chord="Cb"', $song->lyrics);
        $this->assertStringContainsString('data-chord="Gb/Bb"', $song->lyrics);
    }

    public function test_edit_page_shows_links_section(): void
    {
        $song = Song::factory()->create();
        Link::factory()->for($song, 'linkable')->create(['label' => 'Noodid PDF']);

        $this->get("/admin/songs/{$song->id}/edit")
            ->assertOk()
            ->assertSee('Noodid PDF')
            ->assertSee("/admin/song/{$song->id}/links", false);
    }

    public function test_song_can_be_deleted_with_links_and_files(): void
    {
        $song = Song::factory()->create();
        $path = UploadedFile::fake()->create('noodid.pdf', 50, 'application/pdf')->store('links', 'public');
        $link = Link::factory()->for($song, 'linkable')->file($path)->create();

        $this->delete("/admin/songs/{$song->id}")
            ->assertRedirect('/admin/songs');

        $this->assertModelMissing($song);
        $this->assertModelMissing($link);
        Storage::disk('public')->assertMissing($path);
    }
}
