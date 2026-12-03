<?php

namespace Tests\Feature\Admin;

use App\Enums\VerseSection;
use App\Models\User;
use App\Models\Verse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_guest_cannot_open_verses(): void
    {
        auth()->logout();

        $this->get('/admin/verses')->assertRedirect('/login');
    }

    public function test_index_lists_verses_and_filters_by_section(): void
    {
        Verse::factory()->create(['text' => 'Üldine salm']);
        Verse::factory()->section(VerseSection::Song)->pinned()->create(['text' => 'Laulusalm']);

        $this->get('/admin/verses')
            ->assertOk()
            ->assertSee('Üldine salm')
            ->assertSee('Laulusalm')
            ->assertSee('püsiv');

        $this->get('/admin/verses?section=song')
            ->assertSee('Laulusalm')
            ->assertDontSee('Üldine salm');

        $this->get('/admin/verses?q=Laulu')
            ->assertSee('Laulusalm')
            ->assertDontSee('Üldine salm');
    }

    public function test_create_form_offers_four_sections_and_preselects_filter(): void
    {
        $this->get('/admin/verses/create?section=author')
            ->assertOk()
            ->assertSee('<option value="author" selected', false)
            ->assertSee('<option value="general"', false)
            ->assertSee('<option value="document"', false)
            ->assertSee('<option value="song"', false);
    }

    public function test_verse_can_be_created(): void
    {
        $this->post('/admin/verses', ['section' => 'document', 'text' => '  Jumal on armastus. (1Jh 4:8)  ', 'is_pinned' => '1'])
            ->assertRedirect('/admin/verses?section=document')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('verses', [
            'section' => 'document',
            'text' => 'Jumal on armastus. (1Jh 4:8)',
            'is_pinned' => true,
        ]);
    }

    public function test_input_is_validated(): void
    {
        $this->post('/admin/verses', ['section' => 'wrong', 'text' => ''])
            ->assertSessionHasErrors(['section', 'text']);

        $this->post('/admin/verses', ['section' => 'general', 'text' => str_repeat('a', 501)])
            ->assertSessionHasErrors('text');

        $this->assertDatabaseCount('verses', 0);
    }

    public function test_verse_can_be_updated(): void
    {
        $verse = Verse::factory()->create(['text' => 'Vana']);

        $this->put("/admin/verses/{$verse->id}", ['section' => 'author', 'text' => 'Uus', 'is_pinned' => '1'])
            ->assertRedirect('/admin/verses?section=author');

        $verse->refresh();
        $this->assertSame('Uus', $verse->text);
        $this->assertSame(VerseSection::Author, $verse->section);
        $this->assertTrue($verse->is_pinned);
    }

    public function test_only_one_verse_is_pinned_per_section(): void
    {
        $old = Verse::factory()->section(VerseSection::Song)->pinned()->create();
        $otherSection = Verse::factory()->section(VerseSection::Document)->pinned()->create();

        $this->post('/admin/verses', ['section' => 'song', 'text' => 'Uus püsiv', 'is_pinned' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertFalse($old->fresh()->is_pinned);
        $this->assertTrue(Verse::where('text', 'Uus püsiv')->sole()->is_pinned);
        // Teise jaotise püsivus ei muutu
        $this->assertTrue($otherSection->fresh()->is_pinned);
    }

    public function test_verse_can_be_deleted(): void
    {
        $verse = Verse::factory()->section(VerseSection::Song)->create();

        $this->delete("/admin/verses/{$verse->id}")
            ->assertRedirect('/admin/verses?section=song')
            ->assertSessionHas('status');

        $this->assertModelMissing($verse);
    }
}
