<?php

namespace Tests\Feature;

use App\Enums\VerseSection;
use App\Models\Category;
use App\Models\Document;
use App\Models\Song;
use App\Models\Verse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVerseBarTest extends TestCase
{
    use RefreshDatabase;

    private const BAR = 'class="verse-bar';

    public function test_each_list_page_shows_its_section_verse(): void
    {
        Verse::factory()->create(['text' => 'Üldine salm']);
        Verse::factory()->section(VerseSection::Document)->create(['text' => 'Dokumendisalm']);
        Verse::factory()->section(VerseSection::Song)->create(['text' => 'Laulusalm']);
        Verse::factory()->section(VerseSection::Author)->create(['text' => 'Autorisalm']);

        $this->get('/')->assertOk()->assertSee('Üldine salm')->assertDontSee('Dokumendisalm');
        $this->get('/dokumendid')->assertOk()->assertSee('Dokumendisalm')->assertDontSee('Üldine salm');
        $this->get('/laulud')->assertOk()->assertSee('Laulusalm')->assertDontSee('Üldine salm');
        $this->get('/autorid')->assertOk()->assertSee('Autorisalm')->assertDontSee('Üldine salm');
    }

    public function test_category_pages_use_their_section_verse(): void
    {
        $songCategory = Category::factory()->song()->create(['slug' => 'joululaulud']);
        Song::factory()->for($songCategory)->create();
        $documentCategory = Category::factory()->document()->create(['slug' => 'artiklid']);
        Document::factory()->for($documentCategory)->create();

        Verse::factory()->section(VerseSection::Song)->create(['text' => 'Laulusalm']);
        Verse::factory()->section(VerseSection::Document)->create(['text' => 'Dokumendisalm']);

        $this->get('/laulud/joululaulud')->assertSee('Laulusalm');
        $this->get('/dokumendid/artiklid')->assertSee('Dokumendisalm');
    }

    public function test_pinned_verse_is_always_shown(): void
    {
        Verse::factory()->section(VerseSection::Song)->count(5)->create(['text' => 'Juhuslik salm']);
        Verse::factory()->section(VerseSection::Song)->pinned()->create(['text' => 'Püsiv salm']);

        for ($i = 0; $i < 5; $i++) {
            $this->get('/laulud')->assertSee('Püsiv salm')->assertDontSee('Juhuslik salm');
        }
    }

    public function test_section_without_verses_falls_back_to_general_verse(): void
    {
        Verse::factory()->create(['text' => 'Üldine salm']);

        $this->get('/autorid')->assertSee('Üldine salm');
    }

    public function test_bar_is_hidden_on_detail_pages_and_without_verses(): void
    {
        $this->get('/')->assertOk()->assertDontSee(self::BAR, false);

        Verse::factory()->create();
        Song::factory()->create(['slug' => 'laul']);
        Document::factory()->create(['slug' => 'dokument']);

        $this->get('/laul/laul')->assertOk()->assertDontSee(self::BAR, false);
        $this->get('/dokument/dokument')->assertOk()->assertDontSee(self::BAR, false);
    }

    public function test_verse_text_is_escaped(): void
    {
        Verse::factory()->create(['text' => '<script>alert(1)</script>']);

        $this->get('/')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_pick_prefers_pinned_then_random_then_general(): void
    {
        $this->assertNull(Verse::pick(VerseSection::Song));

        $general = Verse::factory()->create();
        $this->assertTrue($general->is(Verse::pick(VerseSection::Song)));

        $own = Verse::factory()->section(VerseSection::Song)->create();
        $this->assertTrue($own->is(Verse::pick(VerseSection::Song)));

        Verse::factory()->section(VerseSection::Song)->count(3)->create();
        $pinned = Verse::factory()->section(VerseSection::Song)->pinned()->create();
        $this->assertTrue($pinned->is(Verse::pick(VerseSection::Song)));
    }
}
