<?php

namespace Tests\Feature\Admin;

use App\Models\Chapter;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Peatüki (jutluse) muutmisleht redaktoriga
class ChapterTextTest extends TestCase
{
    use RefreshDatabase;

    private const BODY = '<p><span class="page-mark" title="Lehekülg 11">11</span> "Armu" kae'
        .'<span class="unsure" title="Ebakindel sõna">[?]</span> <em>hind</em></p>'."\n".'<p>Teine lõik &amp; lõpp</p>';

    private Chapter $chapter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chapter = Chapter::factory()->for(Document::factory())->withText(self::BODY)
            ->create(['title' => 'Armu hind', 'pdf_page' => 11, 'description' => 'Kirjeldus']);
    }

    public function test_guest_cannot_edit(): void
    {
        $this->get("/admin/chapters/{$this->chapter->id}/edit")->assertRedirect('/login');
        $this->put("/admin/chapters/{$this->chapter->id}/text", $this->data(['title' => 'Võõras']))->assertRedirect('/login');

        $this->assertSame('Armu hind', $this->chapter->refresh()->title);
    }

    public function test_edit_page_shows_marks_as_in_word(): void
    {
        $this->login()->get("/admin/chapters/{$this->chapter->id}/edit")
            ->assertOk()
            ->assertSee('data-editor="chapter"', false)
            ->assertSee('[11] "Armu" kae[?] <em>hind</em>')
            ->assertDontSee('page-mark');
    }

    public function test_all_fields_and_text_are_saved(): void
    {
        $this->save([
            'title' => 'Armu kallis hind',
            'bible_passage' => '1Pt 1:13',
            'date' => '1966-01-09',
            'pdf_page' => '12',
            'description' => 'Uus kirjeldus',
            'body' => '<p>[12] Parandatud <strong>tekst</strong> [...] ja sõna[?]</p>',
        ]);

        $this->assertSame('Armu kallis hind', $this->chapter->title);
        $this->assertSame('1Pt 1:13', $this->chapter->bible_passage);
        $this->assertSame('1966-01-09', $this->chapter->date->toDateString());
        $this->assertSame(12, $this->chapter->pdf_page);
        $this->assertSame('Uus kirjeldus', $this->chapter->description);
        $this->assertSame('<p><span class="page-mark" title="Lehekülg 12">12</span> Parandatud <strong>tekst</strong> '
            .'<span class="unsure" title="Loetamatu koht">[...]</span> ja sõna'
            .'<span class="unsure" title="Ebakindel sõna">[?]</span></p>', $this->chapter->body);
        $this->assertNotNull($this->chapter->text_edited_at);
    }

    public function test_saving_without_text_changes_keeps_text_byte_for_byte_and_unprotected(): void
    {
        // Redaktor teeb topelttühikud üheks; see ei ole teksti muutmine
        $body = str_replace('Teine lõik', 'Teine  lõik', self::BODY);
        $this->chapter->forceFill(['body' => $body])->save();

        $this->save(['title' => 'Ainult pealkiri']);

        $this->assertSame('Ainult pealkiri', $this->chapter->title);
        $this->assertSame($body, $this->chapter->body);
        $this->assertNull($this->chapter->text_edited_at);
    }

    public function test_import_protection_can_be_switched_on_and_off(): void
    {
        $this->save(['protect_text' => '1']);
        $this->assertNotNull($this->chapter->text_edited_at);

        $this->save(['protect_text' => '0']);
        $this->assertNull($this->chapter->text_edited_at);
    }

    public function test_dangerous_and_pasted_markup_is_cleaned_but_text_is_kept(): void
    {
        $this->save(['body' => '<div><p style="color:red" onclick="x()">Kleebitud <span class="a">tekst</span></p></div>'
            .'<script>alert(1)</script><p>&nbsp;</p>']);

        $this->assertSame('<p>Kleebitud tekst</p>', $this->chapter->body);
    }

    public function test_corrected_text_is_searchable_also_by_dictionary_form(): void
    {
        // Sõna "käe" algvorm on teada teisest jutlusest
        Chapter::factory()->for($this->chapter->document)->withText('<p>käe</p>', 'käsi:käe:kätt')->create();

        $this->save(['body' => '<p>Armu käe hind</p>']);

        $this->assertSame(' armu käe hind | käsi:käe ', $this->chapter->search_text);
        $this->get('/dokumendid?q=käsi')->assertSee('Armu <mark>käe</mark> hind', false);
    }

    public function test_emptied_text_removes_public_page(): void
    {
        $this->save(['body' => '', 'protect_text' => '1']);

        $this->assertNull($this->chapter->body);
        $this->assertNull($this->chapter->search_text);
        $this->assertNull($this->chapter->text_edited_at);
        $this->get('/jutlus/'.$this->chapter->urlKey())->assertNotFound();
    }

    public function test_invalid_data_is_not_saved(): void
    {
        $this->login()
            ->put("/admin/chapters/{$this->chapter->id}/text", $this->data(['title' => '', 'date' => '9.01.1966', 'pdf_page' => '0']))
            ->assertSessionHasErrors(['title', 'date', 'pdf_page']);

        $this->assertSame('Armu hind', $this->chapter->refresh()->title);
    }

    private function login(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function save(array $changes): void
    {
        $this->login()
            ->put("/admin/chapters/{$this->chapter->id}/text", $this->data($changes))
            ->assertSessionHasNoErrors()
            ->assertRedirect("/admin/chapters/{$this->chapter->id}/edit");

        $this->chapter->refresh();
    }

    // Vormi andmed nii, nagu muutmisleht need muutmata kujul saadab
    private function data(array $changes): array
    {
        return $changes + [
            'title' => 'Armu hind',
            'bible_passage' => '',
            'date' => '',
            'pdf_page' => '11',
            'description' => 'Kirjeldus',
            'body' => "<p>[11] \"Armu\" kae[?] <em>hind</em></p>\n<p>Teine lõik &amp; lõpp</p>",
            'protect_text' => '0',
        ];
    }
}
