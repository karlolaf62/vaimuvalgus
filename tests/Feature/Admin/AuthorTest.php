<?php

namespace Tests\Feature\Admin;

use App\Enums\AuthorRole;
use App\Models\Author;
use App\Models\Authorable;
use App\Models\Category;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorTest extends TestCase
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
            'name' => 'Martin Luther',
            'sort_name' => 'Luther, Martin',
            'born' => '10.11.1483, Eisleben',
            'died' => '18.02.1546, Eisleben',
            'occupation' => 'reformaator',
            'summary' => 'Saksa reformaator.',
            'biography' => '<p>Elulugu</p>',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_index_lists_and_filters_authors(): void
    {
        Author::factory()->create(['name' => 'Avaldatud Autor', 'sort_name' => 'Autor, Avaldatud']);
        Author::factory()->draft()->create(['name' => 'Mustand Isik', 'sort_name' => 'Isik, Mustand']);

        $this->get('/admin/authors')
            ->assertOk()
            ->assertSee('Autor, Avaldatud')
            ->assertSee('Isik, Mustand');

        $this->get('/admin/authors?status=draft')
            ->assertOk()
            ->assertSee('Isik, Mustand')
            ->assertDontSee('Autor, Avaldatud');

        $this->get('/admin/authors?q=Mustand')
            ->assertOk()
            ->assertDontSee('Autor, Avaldatud');
    }

    public function test_author_can_be_created_and_biography_is_cleaned(): void
    {
        $response = $this->post('/admin/authors', $this->validData([
            'biography' => '<p onclick="x()">Tere</p><script>alert(1)</script>',
        ]));

        $author = Author::sole();
        $response->assertRedirect("/admin/authors/{$author->id}/edit");

        $this->assertSame('martin-luther', $author->slug);
        $this->assertStringContainsString('Tere', $author->biography);
        $this->assertStringNotContainsString('script', $author->biography);
        $this->assertStringNotContainsString('onclick', $author->biography);
        $this->assertSame('10.11.1483, Eisleben – 18.02.1546, Eisleben', $author->lifespan());
    }

    public function test_sort_name_defaults_to_name(): void
    {
        $this->post('/admin/authors', $this->validData(['sort_name' => '']));

        $this->assertSame('Martin Luther', Author::sole()->sort_name);
    }

    public function test_name_is_required(): void
    {
        $this->post('/admin/authors', ['name' => ''])->assertSessionHasErrors('name');
    }

    public function test_photo_is_cropped_to_portrait_webp_and_can_be_removed(): void
    {
        $this->post('/admin/authors', $this->validData([
            'photo' => UploadedFile::fake()->image('portree.jpg', 1200, 1200),
        ]));
        $author = Author::sole();

        $this->assertStringStartsWith('authors/', $author->photo);
        $this->assertStringEndsWith('.webp', $author->photo);
        [$width, $height] = getimagesize(Storage::disk('public')->path($author->photo));
        $this->assertSame([600, 800], [$width, $height]);

        $path = $author->photo;
        $this->put("/admin/authors/{$author->id}", $this->validData(['remove_photo' => '1']));

        $this->assertNull($author->fresh()->photo);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_url_link_can_be_added_to_author(): void
    {
        $author = Author::factory()->create();

        $this->post("/admin/author/{$author->id}/links", [
            'type' => 'url',
            'label' => 'Wikipedia',
            'url' => 'https://et.wikipedia.org/wiki/Martin_Luther',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Wikipedia', $author->links()->sole()->label);
    }

    public function test_author_can_be_attached_to_song_moved_and_removed(): void
    {
        $song = Song::factory()->create();
        $first = Author::factory()->create();
        $second = Author::factory()->create();

        $this->post("/admin/song/{$song->id}/authors", ['author_id' => $first->id, 'role' => 'lyrics'])
            ->assertSessionHasNoErrors();
        $this->post("/admin/song/{$song->id}/authors", ['author_id' => $second->id, 'role' => 'music'])
            ->assertSessionHasNoErrors();

        $this->assertSame([$first->id, $second->id], $song->authors()->pluck('authors.id')->all());

        // Järjekorra muutmine
        $pivot = Authorable::where('author_id', $second->id)->sole();
        $this->post("/admin/authorables/{$pivot->id}/move/up")->assertRedirect();
        $this->assertSame([$second->id, $first->id], $song->authors()->pluck('authors.id')->all());

        // Eemaldamine ei kustuta autorit
        $this->delete("/admin/authorables/{$pivot->id}")->assertRedirect();
        $this->assertSame([$first->id], $song->authors()->pluck('authors.id')->all());
        $this->assertModelExists($second);
    }

    public function test_duplicate_role_and_wrong_role_are_rejected(): void
    {
        $song = Song::factory()->create();
        $author = Author::factory()->create();

        $this->post("/admin/song/{$song->id}/authors", ['author_id' => $author->id, 'role' => 'lyrics']);
        $this->post("/admin/song/{$song->id}/authors", ['author_id' => $author->id, 'role' => 'lyrics'])
            ->assertSessionHasErrorsIn('authorable', 'author_id');

        // 'compiler' on ainult dokumentide roll
        $this->post("/admin/song/{$song->id}/authors", ['author_id' => $author->id, 'role' => 'compiler'])
            ->assertSessionHasErrorsIn('authorable', 'role');

        $this->assertSame(1, Authorable::count());
    }

    public function test_author_can_be_attached_to_document(): void
    {
        $document = Document::factory()->for(Category::factory()->document())->create();
        $author = Author::factory()->create();

        $this->post("/admin/document/{$document->id}/authors", ['author_id' => $author->id, 'role' => 'author'])
            ->assertSessionHasNoErrors();

        $this->get("/admin/documents/{$document->id}/edit")
            ->assertOk()
            ->assertSee($author->name);

        $this->assertSame(AuthorRole::Author->value, $document->authors()->sole()->pivot->role);
    }

    public function test_deleting_author_removes_photo_links_and_relations(): void
    {
        $this->post('/admin/authors', $this->validData([
            'photo' => UploadedFile::fake()->image('portree.jpg', 600, 800),
        ]));
        $author = Author::sole();
        $author->links()->create(['label' => 'Koduleht', 'type' => 'url', 'url' => 'https://example.com']);
        $song = Song::factory()->create();
        $song->authors()->attach($author->id, ['role' => 'lyrics', 'sort_order' => 1]);

        $this->delete("/admin/authors/{$author->id}")->assertRedirect('/admin/authors');

        $this->assertModelMissing($author);
        Storage::disk('public')->assertMissing($author->photo);
        $this->assertSame(0, Link::count());
        $this->assertSame(0, Authorable::count());
        $this->assertModelExists($song);
    }

    public function test_deleting_song_removes_author_relations_but_keeps_author(): void
    {
        $author = Author::factory()->create();
        $song = Song::factory()->create();
        $song->authors()->attach($author->id, ['role' => 'music', 'sort_order' => 1]);

        $this->delete("/admin/songs/{$song->id}");

        $this->assertSame(0, Authorable::count());
        $this->assertModelExists($author);
    }
}
