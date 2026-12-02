<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAuthorTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_published_authors_grouped_by_sort_name(): void
    {
        Author::factory()->create(['name' => 'Martin Luther', 'sort_name' => 'Luther, Martin']);
        Author::factory()->create(['name' => 'Jakob Hurt', 'sort_name' => 'Hurt, Jakob']);
        Author::factory()->draft()->create(['name' => 'Salajane Autor']);

        $this->get('/autorid')
            ->assertOk()
            ->assertSeeInOrder(['Jakob Hurt', 'Martin Luther'])
            ->assertDontSee('Salajane Autor');
    }

    public function test_index_search_finds_by_name(): void
    {
        Author::factory()->create(['name' => 'Martin Luther']);
        Author::factory()->create(['name' => 'Jakob Hurt']);

        $this->get('/autorid?q=Luther')
            ->assertOk()
            ->assertSee('Martin Luther')
            ->assertDontSee('Jakob Hurt');
    }

    public function test_author_page_shows_details_songs_documents_and_links(): void
    {
        $author = Author::factory()->create([
            'name' => 'Martin Luther',
            'slug' => 'martin-luther',
            'born' => '1483',
            'died' => '1546',
            'biography' => '<p>Saksa reformaator</p>',
        ]);
        $song = Song::factory()->create(['title' => 'Üks kindel linn']);
        $song->authors()->attach($author->id, ['role' => 'lyrics', 'sort_order' => 1]);
        $song->authors()->attach($author->id, ['role' => 'music', 'sort_order' => 2]);
        $document = Document::factory()->for(Category::factory()->document())->create(['title' => 'Väike katekismus']);
        $document->authors()->attach($author->id, ['role' => 'author', 'sort_order' => 1]);
        Link::factory()->for($author, 'linkable')->create(['label' => 'Wikipedia']);

        $this->get('/autor/martin-luther')
            ->assertOk()
            ->assertSee('Martin Luther')
            ->assertSee('1483 – 1546')
            ->assertSee('<p>Saksa reformaator</p>', false)
            ->assertSee('Üks kindel linn')
            ->assertSee('Sõnad')
            ->assertSee('Viis')
            ->assertSee('Väike katekismus')
            ->assertSee('Wikipedia');
    }

    public function test_author_page_hides_draft_songs_from_guests(): void
    {
        $author = Author::factory()->create(['slug' => 'autor']);
        Song::factory()->draft()->create(['title' => 'Mustandlaul'])
            ->authors()->attach($author->id, ['role' => 'lyrics', 'sort_order' => 1]);

        $this->get('/autor/autor')->assertOk()->assertDontSee('Mustandlaul');
    }

    public function test_draft_author_is_hidden_from_guests_but_visible_to_admin(): void
    {
        Author::factory()->draft()->create(['slug' => 'mustand']);

        $this->get('/autor/mustand')->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get('/autor/mustand')
            ->assertOk()
            ->assertSee('mustand – avalikult nähtamatu');
    }

    public function test_song_page_links_to_author_and_falls_back_to_text(): void
    {
        $author = Author::factory()->create(['name' => 'Martin Luther', 'slug' => 'martin-luther']);
        $song = Song::factory()->create([
            'slug' => 'laul',
            'lyrics_author' => 'Tekstiväli Sõnad',
            'music_author' => 'Tekstiväli Viis',
        ]);
        $song->authors()->attach($author->id, ['role' => 'lyrics', 'sort_order' => 1]);

        $this->get('/laul/laul')
            ->assertOk()
            ->assertSee('Sõnad: <a href="'.route('authors.show', 'martin-luther').'">Martin Luther</a>', false)
            // Viisi rollis seotud autorit pole – näidatakse tekstivälja
            ->assertSee('Viis: Tekstiväli Viis')
            ->assertDontSee('Tekstiväli Sõnad');
    }

    public function test_unpublished_author_is_shown_without_link(): void
    {
        $author = Author::factory()->draft()->create(['name' => 'Mustand Autor', 'slug' => 'mustand-autor']);
        $song = Song::factory()->create(['slug' => 'laul']);
        $song->authors()->attach($author->id, ['role' => 'music', 'sort_order' => 1]);

        $this->get('/laul/laul')
            ->assertOk()
            ->assertSee('Viis: Mustand Autor')
            ->assertDontSee(route('authors.show', 'mustand-autor'));
    }

    public function test_document_page_shows_authors(): void
    {
        $author = Author::factory()->create(['name' => 'Jakob Hurt', 'slug' => 'jakob-hurt']);
        $document = Document::factory()->for(Category::factory()->document())->create(['slug' => 'dokument']);
        $document->authors()->attach($author->id, ['role' => 'compiler', 'sort_order' => 1]);

        $this->get('/dokument/dokument')
            ->assertOk()
            ->assertSee('Koostaja: <a href="'.route('authors.show', 'jakob-hurt').'">Jakob Hurt</a>', false);
    }

    public function test_unknown_author_returns_404(): void
    {
        $this->get('/autor/olematu')->assertNotFound();
    }
}
