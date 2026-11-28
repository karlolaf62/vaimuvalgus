<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->category = Category::factory()->document()->create(['name' => 'Artiklid']);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'category_id' => $this->category->id,
            'title' => 'Uus dokument',
            'summary' => 'Lühike kokkuvõte',
            'body' => '<p>Tekst</p>',
            'keywords' => 'märksõna',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_index_lists_and_filters_documents(): void
    {
        Document::factory()->for($this->category)->create(['title' => 'Esimene artikkel']);
        Document::factory()->for($this->category)->draft()->create(['title' => 'Mustandi pealkiri']);

        $this->get('/admin/documents')
            ->assertOk()
            ->assertSee('Esimene artikkel')
            ->assertSee('Mustandi pealkiri');

        $this->get('/admin/documents?status=draft')
            ->assertOk()
            ->assertSee('Mustandi pealkiri')
            ->assertDontSee('Esimene artikkel');

        $this->get('/admin/documents?q=Esimene')
            ->assertOk()
            ->assertSee('Esimene artikkel')
            ->assertDontSee('Mustandi pealkiri');
    }

    public function test_create_page_loads_editor(): void
    {
        $this->get('/admin/documents/create')
            ->assertOk()
            ->assertSee('vendor/tinymce/tinymce.min.js', false)
            ->assertSee('build/js/editor.js', false)
            ->assertSee('data-editor="document"', false);
    }

    public function test_document_can_be_created_and_body_is_cleaned(): void
    {
        $response = $this->post('/admin/documents', $this->validData([
            'body' => '<p onclick="alert(1)">Tere <strong>maailm</strong></p><script>alert(1)</script><a href="javascript:alert(1)">x</a>',
        ]));

        $document = Document::sole();
        $response->assertRedirect("/admin/documents/{$document->id}/edit");

        $this->assertSame('uus-dokument', $document->slug);
        $this->assertTrue($document->is_published);
        $this->assertSame(1, $document->sort_order);
        $this->assertStringContainsString('<strong>maailm</strong>', $document->body);
        $this->assertStringNotContainsString('script', $document->body);
        $this->assertStringNotContainsString('onclick', $document->body);
        $this->assertStringNotContainsString('javascript:', $document->body);
    }

    public function test_links_in_body_get_rel_noopener(): void
    {
        $this->post('/admin/documents', $this->validData([
            'body' => '<p><a href="https://example.com" target="_blank">link</a></p>',
        ]));

        $this->assertStringContainsString('rel="noopener noreferrer"', Document::sole()->body);
    }

    public function test_long_body_is_not_truncated(): void
    {
        $body = '<p>'.str_repeat('Pikk tekst. ', 5000).'</p>';

        $this->post('/admin/documents', $this->validData(['body' => $body]));

        $this->assertSame(mb_strlen(trim($body)), mb_strlen(Document::sole()->body));
    }

    public function test_new_document_goes_to_end_of_category(): void
    {
        Document::factory()->for($this->category)->create(['sort_order' => 5]);

        $this->post('/admin/documents', $this->validData(['title' => 'Viimane']));

        $this->assertSame(6, Document::where('title', 'Viimane')->sole()->sort_order);
    }

    public function test_category_must_be_document_category(): void
    {
        $songCategory = Category::factory()->song()->create();

        $this->post('/admin/documents', $this->validData(['category_id' => $songCategory->id]))
            ->assertSessionHasErrors(['category_id' => 'Valitud kategooria ei ole dokumentide kategooria.']);

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->post('/admin/documents', ['title' => '', 'body' => ''])
            ->assertSessionHasErrors(['title', 'body', 'category_id']);
    }

    public function test_header_image_is_cropped_to_16_9_and_saved_as_webp(): void
    {
        $this->post('/admin/documents', $this->validData([
            'header_image' => UploadedFile::fake()->image('pilt.jpg', 2400, 1800),
        ]));

        $path = Document::sole()->header_image;

        $this->assertStringStartsWith('headers/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        [$width, $height] = getimagesize(Storage::disk('public')->path($path));
        $this->assertSame([1600, 900], [$width, $height]);
    }

    public function test_small_header_image_is_not_enlarged(): void
    {
        $this->post('/admin/documents', $this->validData([
            'header_image' => UploadedFile::fake()->image('vaike.png', 800, 800),
        ]));

        [$width, $height] = getimagesize(Storage::disk('public')->path(Document::sole()->header_image));

        $this->assertLessThanOrEqual(800, $width);
        $this->assertEqualsWithDelta(16 / 9, $width / $height, 0.02);
    }

    public function test_header_image_can_be_replaced_and_removed(): void
    {
        $this->post('/admin/documents', $this->validData([
            'header_image' => UploadedFile::fake()->image('esimene.jpg', 1600, 900),
        ]));
        $document = Document::sole();
        $firstPath = $document->header_image;

        // Asendamine: vana fail kustutatakse
        $this->put("/admin/documents/{$document->id}", $this->validData([
            'header_image' => UploadedFile::fake()->image('teine.jpg', 1600, 900),
        ]));
        $secondPath = $document->fresh()->header_image;

        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Eemaldamine
        $this->put("/admin/documents/{$document->id}", $this->validData(['remove_header_image' => '1']));

        $this->assertNull($document->fresh()->header_image);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_changing_category_moves_document_to_end_of_new_category(): void
    {
        $other = Category::factory()->document()->create();
        Document::factory()->for($other)->create(['sort_order' => 3]);
        $document = Document::factory()->for($this->category)->create(['sort_order' => 1]);

        $this->put("/admin/documents/{$document->id}", $this->validData(['category_id' => $other->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame(4, $document->fresh()->sort_order);
    }

    public function test_document_can_be_moved_within_category(): void
    {
        $first = Document::factory()->for($this->category)->create(['sort_order' => 1]);
        $second = Document::factory()->for($this->category)->create(['sort_order' => 2]);
        $third = Document::factory()->for($this->category)->create(['sort_order' => 3]);

        $this->post("/admin/documents/{$third->id}/move/up")->assertRedirect();

        $this->assertSame(
            [$first->id, $third->id, $second->id],
            Document::ordered()->pluck('id')->all()
        );

        // Esimest ei saa üles liigutada
        $this->post("/admin/documents/{$first->id}/move/up");
        $this->assertSame($first->id, Document::ordered()->value('id'));
    }

    public function test_document_can_be_deleted_with_files(): void
    {
        $this->post('/admin/documents', $this->validData([
            'header_image' => UploadedFile::fake()->image('pilt.jpg', 1600, 900),
        ]));
        $document = Document::sole();

        $this->delete("/admin/documents/{$document->id}")
            ->assertRedirect('/admin/documents')
            ->assertSessionHas('status');

        $this->assertModelMissing($document);
        Storage::disk('public')->assertMissing($document->header_image);
    }
}
