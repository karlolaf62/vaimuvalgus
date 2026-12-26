<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Chapter;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Peatüki (jutluse) täisteksti leht ja otsing täistekstist
class PublicChapterTest extends TestCase
{
    use RefreshDatabase;

    private Document $document;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::factory()->document()->create(['name' => 'Jutlused', 'slug' => 'jutlused']);
        $this->document = Document::factory()->for($category)->create(['title' => 'Jutlused 1966', 'slug' => 'jutlused-1966']);
    }

    public function test_chapter_page_shows_text_with_ascii_url(): void
    {
        $chapter = $this->chapter(['title' => '"Kes võib tulla..." Üks öö & häda', 'pdf_page' => 11],
            '<p><span class="page-mark" title="Lehekülg 11">11</span> Armu <em>kallis</em> hind</p>');

        $this->assertSame($chapter->id.'-kes-voib-tulla-uks-oo-hada', $chapter->urlKey());

        $this->get('/jutlus/'.$chapter->urlKey())
            ->assertOk()
            ->assertSee('Armu <em>kallis</em> hind', false)
            ->assertSee('Jutlused 1966')
            ->assertSee('lk 11');
    }

    public function test_wrong_or_missing_title_redirects_to_canonical_url(): void
    {
        $chapter = $this->chapter(['title' => 'Uus pealkiri']);

        foreach ([$chapter->id, $chapter->id.'-vana-pealkiri'] as $key) {
            $this->get('/jutlus/'.$key)
                ->assertStatus(301)
                ->assertRedirect(route('chapters.show', $chapter->id.'-uus-pealkiri'));
        }
    }

    public function test_chapter_without_text_and_unknown_chapter_are_not_found(): void
    {
        $chapter = Chapter::factory()->for($this->document)->create();

        $this->get('/jutlus/'.$chapter->urlKey())->assertNotFound();
        $this->get('/jutlus/999999')->assertNotFound();
    }

    public function test_chapter_of_draft_or_hidden_document_is_only_for_admin(): void
    {
        $hidden = Category::factory()->document()->create(['is_hidden' => true]);
        $documents = [Document::factory()->draft()->create(), Document::factory()->for($hidden)->create()];
        $chapters = array_map(fn ($document) => Chapter::factory()->for($document)
            ->withText('<p>Salajane tekst</p>')->create(), $documents);

        foreach ($chapters as $chapter) {
            $this->get('/jutlus/'.$chapter->urlKey())->assertNotFound();
        }
        $this->get('/dokumendid?q=salajane')->assertOk()->assertDontSee('Leitud jutlused');

        $this->actingAs(User::factory()->create());
        foreach ($chapters as $chapter) {
            $this->get('/jutlus/'.$chapter->urlKey())->assertOk()->assertSee('eelvaade – avalikult nähtamatu');
        }
    }

    public function test_previous_and_next_links_skip_chapters_without_text(): void
    {
        $first = $this->chapter(['title' => 'Esimene', 'sort_order' => 1]);
        Chapter::factory()->for($this->document)->create(['title' => 'Tekstita', 'sort_order' => 2]);
        $last = $this->chapter(['title' => 'Viimane', 'sort_order' => 3]);

        $this->get('/jutlus/'.$first->urlKey())
            ->assertSee(route('chapters.show', $last->urlKey()))
            ->assertDontSee('rel="prev"', false)
            ->assertDontSee('Tekstita');
        $this->get('/jutlus/'.$last->urlKey())
            ->assertSee(route('chapters.show', $first->urlKey()))
            ->assertDontSee('rel="next"', false);
    }

    public function test_table_of_contents_links_only_chapters_with_text(): void
    {
        $chapter = $this->chapter(['title' => 'Tekstiga']);
        $empty = Chapter::factory()->for($this->document)->create(['title' => 'Tekstita']);

        $this->get('/dokument/jutlused-1966')
            ->assertOk()
            ->assertSee(route('chapters.show', $chapter->urlKey()))
            ->assertSee('Tekstita')
            ->assertDontSee(route('chapters.show', $empty->urlKey()));
    }

    public function test_search_finds_text_with_highlighted_snippet(): void
    {
        $chapter = $this->chapter(['title' => 'Esimene jutlus'], '<p>Issanda <em>armastus</em> on suur.</p>');
        $this->chapter(['title' => 'Teine jutlus'], '<p>Midagi muud.</p>');

        $this->get('/dokumendid?q=ARMAST')
            ->assertOk()
            ->assertSee('Leitud jutlused')
            ->assertSee(route('chapters.show', $chapter->urlKey()))
            ->assertSee('Issanda <mark>armastus</mark> on suur.', false)
            ->assertDontSee('Teine jutlus');
    }

    public function test_search_requires_all_words_and_finds_short_words(): void
    {
        $this->chapter(['title' => 'Mõlemad'], '<p>Pime öö ja valgus.</p>');
        $this->chapter(['title' => 'Ainult üks'], '<p>Pime päev.</p>');

        $this->get('/dokumendid?q=pime+öö')->assertSee('Mõlemad')->assertDontSee('Ainult üks');
        $this->get('/dokumendid?q=öö')->assertSee('Mõlemad')->assertDontSee('Ainult üks');
    }

    public function test_search_finds_inflected_word_by_dictionary_form(): void
    {
        $this->chapter(['title' => 'Vormid'], '<p>Ta sirutas oma käe välja.</p>', 'käsi:käe:kätt');

        $this->get('/dokumendid?q=käsi')
            ->assertSee('Vormid')
            ->assertSee('oma <mark>käe</mark> välja', false);
    }

    public function test_search_stays_in_category(): void
    {
        $other = Document::factory()->create();
        $this->chapter(['title' => 'Siin'], '<p>armu</p>');
        Chapter::factory()->for($other)->withText('<p>armu</p>')->create(['title' => 'Mujal pool']);

        $this->get('/dokumendid/jutlused?q=armu')->assertSee('Siin')->assertDontSee('Mujal pool');
    }

    public function test_search_input_and_text_are_escaped(): void
    {
        $this->chapter(['title' => 'Märgid'], '<p>Tekst &lt;script&gt;alert(1)&lt;/script&gt; lõpp</p>');

        $this->get('/dokumendid?q='.urlencode('<script>'))
            ->assertOk()
            ->assertSee('&lt;<mark>script</mark>&gt;', false)
            ->assertDontSee('<script>alert(1)', false);

        // LIKE-i erimärgid ei ole otsingusõnad
        $this->get('/dokumendid?q='.urlencode('%_'))->assertOk()->assertDontSee('Leitud jutlused');
    }

    public function test_chapter_page_is_noindex_and_out_of_sitemap_until_allowed(): void
    {
        $this->app->instance('env', 'production');
        $chapter = $this->chapter(['title' => 'Jutlus']);
        $url = route('chapters.show', $chapter->urlKey());

        $this->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->assertStringNotContainsString($url, $this->get('/sitemap.xml')->getContent());

        config(['seo.index_chapters' => true]);
        $this->get($url)->assertOk()->assertHeaderMissing('X-Robots-Tag');
        $this->assertStringContainsString($url, $this->get('/sitemap.xml')->getContent());
    }

    public function test_quick_edit_in_document_keeps_text(): void
    {
        $chapter = $this->chapter(['title' => 'Vana'], '<p>Tekst alles</p>');

        $this->actingAs(User::factory()->create())
            ->put("/admin/chapters/{$chapter->id}", ['chapter' => ['title' => 'Uus', 'body' => '<p>Muudetud</p>']])
            ->assertSessionHasNoErrors();

        $chapter->refresh();
        $this->assertSame('Uus', $chapter->title);
        $this->assertSame('<p>Tekst alles</p>', $chapter->body);
    }

    private function chapter(array $attributes, string $body = '<p>Tekst</p>', string $lemmas = ''): Chapter
    {
        return Chapter::factory()->for($this->document)->withText($body, $lemmas)->create($attributes);
    }
}
