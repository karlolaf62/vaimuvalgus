<?php

namespace Tests\Feature\Admin;

use App\Models\Chapter;
use App\Models\Document;
use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChapterTest extends TestCase
{
    use RefreshDatabase;

    private Document $document;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
        $this->document = Document::factory()->create(['title' => 'Jutlused 2025', 'slug' => 'jutlused-2025']);
    }

    public function test_edit_page_shows_chapter_section(): void
    {
        Chapter::factory()->for($this->document)->create(['title' => 'Kadunud poeg']);

        $this->get("/admin/documents/{$this->document->id}/edit")
            ->assertOk()
            ->assertSee('Peatükid / jutlused')
            ->assertSee('Kadunud poeg')
            ->assertSee('Lisa mitu korraga');
    }

    public function test_chapter_can_be_added(): void
    {
        $this->post("/admin/documents/{$this->document->id}/chapters", ['chapter' => [
            'title' => 'Kadunud poeg',
            'bible_passage' => 'Lk 15:11–32',
            'description' => 'Jutlus armust.',
            'pdf_page' => '87',
        ]])->assertRedirect()->assertSessionHas('status');

        $chapter = $this->document->chapters()->sole();
        $this->assertSame('Kadunud poeg', $chapter->title);
        $this->assertNull($chapter->date);
        $this->assertSame(87, $chapter->pdf_page);
        $this->assertSame(1, $chapter->sort_order);
    }

    public function test_chapter_validation_errors_do_not_touch_document_form(): void
    {
        $this->from("/admin/documents/{$this->document->id}/edit")
            ->post("/admin/documents/{$this->document->id}/chapters", ['chapter' => ['title' => '', 'pdf_page' => '0']])
            ->assertSessionHasErrorsIn('chapter', ['chapter.title', 'chapter.pdf_page']);

        // Dokumendi pealkirja väli ei saa peatüki sisestust (väljad on chapter[...] all)
        $this->get("/admin/documents/{$this->document->id}/edit")
            ->assertSee('value="Jutlused 2025"', false);
    }

    public function test_chapter_can_be_updated_and_cleared(): void
    {
        $chapter = Chapter::factory()->for($this->document)->create(['bible_passage' => 'Mt 5', 'pdf_page' => 3]);

        $this->put("/admin/chapters/{$chapter->id}", ['chapter' => ['title' => 'Uus pealkiri', 'bible_passage' => '', 'pdf_page' => '']])
            ->assertSessionHasNoErrors();

        $chapter->refresh();
        $this->assertSame('Uus pealkiri', $chapter->title);
        $this->assertNull($chapter->bible_passage);
        $this->assertNull($chapter->pdf_page);
    }

    public function test_form_has_no_date_field_and_update_keeps_existing_date(): void
    {
        $chapter = Chapter::factory()->for($this->document)->create(['date' => '2025-03-16']);

        $this->get("/admin/documents/{$this->document->id}/edit")
            ->assertOk()
            ->assertDontSee('name="chapter[date]"', false);

        $this->put("/admin/chapters/{$chapter->id}", ['chapter' => ['title' => 'Uus pealkiri']])
            ->assertSessionHasNoErrors();

        $this->assertSame('2025-03-16', $chapter->refresh()->date->toDateString());
    }

    public function test_chapters_can_be_reordered_and_deleted(): void
    {
        $first = Chapter::factory()->for($this->document)->create(['sort_order' => 1]);
        $second = Chapter::factory()->for($this->document)->create(['sort_order' => 2]);

        $this->post("/admin/chapters/{$second->id}/move/up")->assertRedirect();
        $this->assertSame([$second->id, $first->id], $this->document->chapters()->pluck('id')->all());

        $this->delete("/admin/chapters/{$first->id}")->assertRedirect();
        $this->assertModelMissing($first);
    }

    public function test_bulk_add_appends_chapters(): void
    {
        Chapter::factory()->for($this->document)->create(['sort_order' => 1]);

        $this->post("/admin/documents/{$this->document->id}/chapters/bulk", [
            'lines' => "87 | Kadunud poeg\n95 | Halastaja samaarlane\nAinult pealkiri",
        ])->assertSessionHas('status', '3 peatükki on lisatud.');

        $chapters = $this->document->chapters()->get();
        $this->assertSame([1, 2, 3, 4], $chapters->pluck('sort_order')->all());
        $this->assertSame('Kadunud poeg', $chapters[1]->title);
    }

    public function test_bulk_add_with_errors_adds_nothing(): void
    {
        $this->post("/admin/documents/{$this->document->id}/chapters/bulk", [
            'lines' => "1 | Korras\nx | Vale",
        ])->assertSessionHasErrorsIn('chapterBulk', 'lines');

        $this->assertSame(0, $this->document->chapters()->count());
    }

    public function test_chapters_are_deleted_with_document(): void
    {
        $chapter = Chapter::factory()->for($this->document)->create();

        $this->document->delete();

        $this->assertModelMissing($chapter);
    }

    public function test_admin_document_search_finds_by_chapter(): void
    {
        Chapter::factory()->for($this->document)->create(['title' => 'Halastaja samaarlane', 'bible_passage' => 'Lk 10:25–37']);
        Document::factory()->create(['title' => 'Muu dokument']);

        $this->get('/admin/documents?q=samaarlane')->assertSee('Jutlused 2025')->assertDontSee('Muu dokument');
        $this->get('/admin/documents?q=Lk 10')->assertSee('Jutlused 2025');
    }

    public function test_public_page_shows_table_of_contents_with_page_numbers_without_pdf_links(): void
    {
        Link::factory()->for($this->document, 'linkable')->file('links/jutlused.pdf')->create();
        Chapter::factory()->for($this->document)->create([
            'title' => 'Kadunud poeg',
            'bible_passage' => 'Lk 15:11–32',
            'description' => "Esimene rida\nTeine rida",
            'pdf_page' => 87,
        ]);

        $this->get('/dokument/jutlused-2025')
            ->assertOk()
            ->assertSee('Sisukord')
            ->assertSee('Kadunud poeg')
            ->assertSee('Lk 15:11–32')
            ->assertSee('Esimene rida<br />', false)
            ->assertSee('lk 87')
            // PDF-i ja skaneeritud dokumendi leheküljed ei ühti, seetõttu PDF-i leheküljelinke ei näidata
            ->assertDontSee('#page=87', false);
    }
}
