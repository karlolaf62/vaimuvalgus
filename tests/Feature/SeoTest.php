<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Document;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use SimpleXMLElement;
use Tests\TestCase;

// Otsingumootorid: sitemap.xml, robots.txt ja X-Robots-Tag päis
class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_only_public_content(): void
    {
        $songCategory = Category::factory()->song()->create(['slug' => 'joululaulud']);
        $hiddenSongCategory = Category::factory()->song()->create(['slug' => 'peidetud-laulud', 'is_hidden' => true]);
        Song::factory()->for($songCategory)->create(['slug' => 'avalik-laul']);
        Song::factory()->draft()->create(['slug' => 'mustand-laul']);
        Song::factory()->for($hiddenSongCategory)->create(['slug' => 'peidetud-laul']);

        $documentCategory = Category::factory()->document()->create(['slug' => 'artiklid']);
        $hiddenDocumentCategory = Category::factory()->document()->create(['slug' => 'salajane', 'is_hidden' => true]);
        Document::factory()->for($documentCategory)->create(['slug' => 'avalik-dokument']);
        Document::factory()->for($documentCategory)->draft()->create(['slug' => 'mustand-dokument']);
        Document::factory()->for($hiddenDocumentCategory)->create(['slug' => 'peidetud-dokument']);

        Author::factory()->create(['slug' => 'avalik-autor']);
        Author::factory()->draft()->create(['slug' => 'mustand-autor']);

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        $locs = collect($this->sitemapUrls($response->getContent()))->pluck('loc');

        foreach ([
            route('home'),
            route('songs.index'),
            route('songs.category', 'joululaulud'),
            route('songs.show', 'avalik-laul'),
            route('documents.index'),
            route('documents.category', 'artiklid'),
            route('documents.show', 'avalik-dokument'),
            route('authors.index'),
            route('authors.show', 'avalik-autor'),
        ] as $url) {
            $this->assertContains($url, $locs);
        }

        foreach ([
            route('songs.category', 'peidetud-laulud'),
            route('songs.show', 'mustand-laul'),
            route('songs.show', 'peidetud-laul'),
            route('documents.category', 'salajane'),
            route('documents.show', 'mustand-dokument'),
            route('documents.show', 'peidetud-dokument'),
            route('authors.show', 'mustand-autor'),
        ] as $url) {
            $this->assertNotContains($url, $locs);
        }
    }

    public function test_document_lastmod_follows_chapter_changes(): void
    {
        $this->travelTo(Carbon::parse('2026-01-01 10:00:00'));
        $document = Document::factory()->create(['slug' => 'jutlused']);

        $this->travelTo(Carbon::parse('2026-03-05 12:00:00'));
        Chapter::factory()->for($document)->create();

        $urls = collect($this->sitemapUrls($this->get('/sitemap.xml')->getContent()));
        $entry = $urls->firstWhere('loc', route('documents.show', 'jutlused'));

        $this->assertSame(Carbon::parse('2026-03-05 12:00:00')->utc()->toAtomString(), $entry['lastmod']);
        // Avalehe ja loendi muutmisaeg on hiliseima sisu muutmisaeg
        $this->assertSame($entry['lastmod'], $urls->firstWhere('loc', route('documents.index'))['lastmod']);
    }

    public function test_robots_txt_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /')
            ->assertDontSee('Sitemap:')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_robots_txt_in_production_allows_crawling_and_names_sitemap(): void
    {
        $this->asProduction();

        $content = $this->get('/robots.txt')->assertOk()->getContent();

        $this->assertStringContainsString("Disallow:\n", $content);
        $this->assertStringNotContainsString('Disallow: /', $content);
        $this->assertStringContainsString('Sitemap: '.route('sitemap'), $content);
    }

    public function test_pages_are_noindex_outside_production(): void
    {
        $this->get('/')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_public_pages_are_indexable_in_production(): void
    {
        $this->asProduction();
        Document::factory()->create(['slug' => 'dokument']);

        $this->get('/')->assertOk()->assertHeaderMissing('X-Robots-Tag');
        $this->get('/dokument/dokument')->assertOk()->assertHeaderMissing('X-Robots-Tag');
        $this->get('/sitemap.xml')->assertOk()->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_search_results_admin_and_previews_are_noindex_in_production(): void
    {
        $this->asProduction();
        Document::factory()->draft()->create(['slug' => 'mustand']);

        $this->get('/laulud?q=armu')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->get('/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/admin')->assertRedirect()->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        // Administraatori eelvaade mustandist
        $this->actingAs(User::factory()->create());
        $this->get('/dokument/mustand')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    // Rakendus käitub nagu avalikus serveris (APP_ENV=production)
    private function asProduction(): void
    {
        $this->app->instance('env', 'production');
    }

    /**
     * Sitemapi kirjed massiivina; ühtlasi kontrollib, et XML on korrektne.
     *
     * @return array<int, array{loc: string, lastmod: ?string}>
     */
    private function sitemapUrls(string $xml): array
    {
        $sitemap = new SimpleXMLElement($xml);
        $urls = [];

        foreach ($sitemap->url as $url) {
            $urls[] = [
                'loc' => (string) $url->loc,
                'lastmod' => isset($url->lastmod) ? (string) $url->lastmod : null,
            ];
        }

        return $urls;
    }
}
