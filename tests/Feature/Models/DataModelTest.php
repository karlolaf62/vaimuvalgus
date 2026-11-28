<?php

namespace Tests\Feature\Models;

use App\Enums\CategoryType;
use App\Enums\LinkType;
use App\Models\Category;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DataModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_slug_is_generated_from_title_and_is_unique(): void
    {
        $first = Document::factory()->create(['title' => 'Õnnistatud päev']);
        $second = Document::factory()->create(['title' => 'Õnnistatud päev']);

        $this->assertSame('onnistatud-paev', $first->slug);
        $this->assertSame('onnistatud-paev-2', $second->slug);
    }

    public function test_category_slug_is_unique_only_within_type(): void
    {
        $documentCategory = Category::factory()->document()->create(['name' => 'Jõulud']);
        $songCategory = Category::factory()->song()->create(['name' => 'Jõulud']);

        $this->assertSame('joulud', $documentCategory->slug);
        $this->assertSame('joulud', $songCategory->slug);
        $this->assertSame(CategoryType::Song, $songCategory->fresh()->type);
    }

    public function test_links_use_morph_map_names(): void
    {
        $song = Song::factory()->create();
        Link::factory()->for($song, 'linkable')->create();

        $this->assertDatabaseHas('links', [
            'linkable_type' => 'song',
            'linkable_id' => $song->id,
        ]);
        $this->assertCount(1, $song->links);
    }

    public function test_deleting_document_removes_header_image_links_and_files(): void
    {
        Storage::fake('public');

        $imagePath = UploadedFile::fake()->image('pilt.jpg')->store('headers', 'public');
        $pdfPath = UploadedFile::fake()->create('fail.pdf', 10, 'application/pdf')->store('links', 'public');

        $document = Document::factory()->create(['header_image' => $imagePath]);
        $link = Link::factory()->for($document, 'linkable')->file($pdfPath)->create();

        $document->delete();

        Storage::disk('public')->assertMissing($imagePath);
        Storage::disk('public')->assertMissing($pdfPath);
        $this->assertModelMissing($link);
    }

    public function test_link_href_points_to_url_or_file(): void
    {
        Storage::fake('public');

        $urlLink = Link::factory()->create(['url' => 'https://example.com/lk']);
        $fileLink = Link::factory()->file('links/test.pdf')->create();

        $this->assertSame(LinkType::Url, $urlLink->type);
        $this->assertSame('https://example.com/lk', $urlLink->href());
        $this->assertStringEndsWith('links/test.pdf', $fileLink->href());
    }

    public function test_published_scope_and_category_content_check(): void
    {
        $category = Category::factory()->document()->create();
        Document::factory()->for($category)->create();
        Document::factory()->for($category)->draft()->create();

        $this->assertSame(1, Document::published()->count());
        $this->assertTrue($category->hasContent());
        $this->assertFalse(Category::factory()->song()->create()->hasContent());
    }

    public function test_demo_seeder_runs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Category::count());
        $this->assertSame(2, Category::ofType(CategoryType::Song)->count());
        $this->assertSame(3, Song::count());
    }

    public function test_admin_create_command_creates_user(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nimi', 'Karl')
            ->expectsQuestion('E-post', 'karl@example.com')
            ->expectsQuestion('Parool (vähemalt 10 märki)', 'turvaline-parool')
            ->expectsQuestion('Parool uuesti', 'turvaline-parool')
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', ['email' => 'karl@example.com']);
    }
}
