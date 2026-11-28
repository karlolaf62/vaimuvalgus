<?php

namespace Tests\Feature\Admin;

use App\Enums\LinkType;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    private Document $document;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->document = Document::factory()->create();
    }

    private function storeUrl(): string
    {
        return "/admin/document/{$this->document->id}/links";
    }

    public function test_edit_page_shows_links_section(): void
    {
        Link::factory()->for($this->document, 'linkable')->create(['label' => 'Minu viide']);

        $this->get("/admin/documents/{$this->document->id}/edit")
            ->assertOk()
            ->assertSee('Viited')
            ->assertSee('Minu viide')
            ->assertSee('Lisa viide');
    }

    public function test_url_link_can_be_added(): void
    {
        $this->from("/admin/documents/{$this->document->id}/edit")
            ->post($this->storeUrl(), ['type' => 'url', 'label' => 'Veebileht', 'url' => 'https://example.com'])
            ->assertRedirect("/admin/documents/{$this->document->id}/edit#links");

        $link = $this->document->links()->sole();
        $this->assertSame(LinkType::Url, $link->type);
        $this->assertSame('https://example.com', $link->url);
        $this->assertSame(1, $link->sort_order);
    }

    public function test_pdf_link_can_be_added(): void
    {
        $this->post($this->storeUrl(), [
            'type' => 'file',
            'label' => 'Juhend',
            'file' => UploadedFile::fake()->create('juhend.pdf', 100, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $link = $this->document->links()->sole();
        $this->assertSame(LinkType::File, $link->type);
        $this->assertSame('juhend.pdf', $link->original_filename);
        Storage::disk('public')->assertExists($link->file_path);
    }

    public function test_link_can_be_added_to_song(): void
    {
        $song = Song::factory()->create();

        $this->post("/admin/song/{$song->id}/links", ['type' => 'url', 'label' => 'Noodid', 'url' => 'https://example.com/noodid'])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, $song->links()->count());
    }

    public function test_link_validation(): void
    {
        // URL puudub
        $this->post($this->storeUrl(), ['type' => 'url', 'label' => 'Tühi'])
            ->assertSessionHasErrorsIn('link', ['url' => 'Sisesta veebiaadress.']);

        // Ohtlik skeem
        $this->post($this->storeUrl(), ['type' => 'url', 'label' => 'Halb', 'url' => 'javascript:alert(1)'])
            ->assertSessionHasErrorsIn('link', 'url');

        // Fail ei ole PDF
        $this->post($this->storeUrl(), [
            'type' => 'file',
            'label' => 'Pilt',
            'file' => UploadedFile::fake()->image('pilt.jpg'),
        ])->assertSessionHasErrorsIn('link', 'file');

        $this->assertSame(0, Link::count());
    }

    public function test_unknown_linkable_type_returns_404(): void
    {
        $this->post("/admin/user/1/links", ['type' => 'url', 'label' => 'x', 'url' => 'https://example.com'])
            ->assertNotFound();
    }

    public function test_link_label_can_be_updated(): void
    {
        $link = Link::factory()->for($this->document, 'linkable')->create(['label' => 'Vana']);

        $this->put("/admin/links/{$link->id}", ['label' => 'Uus nimetus'])->assertRedirect();

        $this->assertSame('Uus nimetus', $link->fresh()->label);
    }

    public function test_pdf_link_can_be_deleted_with_file(): void
    {
        $this->post($this->storeUrl(), [
            'type' => 'file',
            'label' => 'Juhend',
            'file' => UploadedFile::fake()->create('juhend.pdf', 100, 'application/pdf'),
        ]);
        $link = Link::sole();

        $this->delete("/admin/links/{$link->id}")->assertRedirect();

        $this->assertModelMissing($link);
        Storage::disk('public')->assertMissing($link->file_path);
    }

    public function test_links_can_be_reordered(): void
    {
        $first = Link::factory()->for($this->document, 'linkable')->create(['sort_order' => 1]);
        $second = Link::factory()->for($this->document, 'linkable')->create(['sort_order' => 2]);

        $this->post("/admin/links/{$second->id}/move/up")->assertRedirect();

        $this->assertSame([$second->id, $first->id], $this->document->links()->pluck('id')->all());
    }
}
