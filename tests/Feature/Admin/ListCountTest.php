<?php

namespace Tests\Feature\Admin;

use App\Enums\CategoryType;
use App\Enums\VerseSection;
use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\Song;
use App\Models\User;
use App\Models\Verse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Kirjete arv haldusloendite kohal
class ListCountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    private function assertListCount(string $url, int $count): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee("Kirjeid: {$count}</p>", false);
    }

    public function test_songs_count_covers_all_pages_and_follows_filter(): void
    {
        // Lehel on 25 kirjet, arv peab näitama kõiki
        Song::factory()->count(26)->create();
        Song::factory()->draft()->count(2)->create();

        $this->assertListCount('/admin/songs', 28);
        $this->assertListCount('/admin/songs?page=2', 28);
        $this->assertListCount('/admin/songs?status=draft', 2);
    }

    public function test_documents_count_follows_filter(): void
    {
        $category = Category::factory()->document()->create();
        Document::factory()->for($category)->count(3)->create();
        Document::factory()->for($category)->draft()->create();

        $this->assertListCount('/admin/documents', 4);
        $this->assertListCount('/admin/documents?status=draft', 1);
    }

    public function test_authors_count_follows_filter(): void
    {
        Author::factory()->count(3)->create();
        Author::factory()->draft()->create();

        $this->assertListCount('/admin/authors', 4);
        $this->assertListCount('/admin/authors?status=draft', 1);
    }

    public function test_verses_count_follows_filter(): void
    {
        Verse::factory()->count(3)->create();
        Verse::factory()->section(VerseSection::Song)->create();

        $this->assertListCount('/admin/verses', Verse::count());
        $this->assertListCount('/admin/verses?section=song', Verse::where('section', VerseSection::Song)->count());
    }

    public function test_categories_count_follows_filter(): void
    {
        Category::factory()->document()->count(3)->create();
        Category::factory()->song()->create();

        $this->assertListCount('/admin/categories', Category::count());
        $this->assertListCount('/admin/categories?type=song', Category::where('type', CategoryType::Song)->count());
    }

    public function test_empty_list_shows_zero(): void
    {
        $this->assertListCount('/admin/songs', 0);
    }
}
