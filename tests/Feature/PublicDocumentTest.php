<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Chapter;
use App\Models\Document;
use App\Models\Link;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_latest_documents_and_categories(): void
    {
        $articles = Category::factory()->document()->create(['name' => 'Artiklid']);
        $hidden = Category::factory()->document()->create(['name' => 'Salajane kategooria', 'is_hidden' => true]);
        $songs = Category::factory()->song()->create(['name' => 'Ülistuslaulud']);

        Document::factory()->for($articles)->create(['title' => 'Avaldatud artikkel']);
        Document::factory()->for($articles)->draft()->create(['title' => 'Mustandi artikkel']);
        Document::factory()->for($hidden)->create(['title' => 'Peidetud artikkel']);
        Song::factory()->for($songs)->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Avaldatud artikkel')
            ->assertSee('Artiklid')
            ->assertSee('Ülistuslaulud')
            ->assertDontSee('Mustandi artikkel')
            ->assertDontSee('Peidetud artikkel')
            ->assertDontSee('Salajane kategooria');
    }

    public function test_documents_index_groups_by_category_and_first_letter(): void
    {
        $category = Category::factory()->document()->create(['name' => 'Õpetused']);
        // Käsitsi järjestus ei mõjuta loendit: näidatakse tähestikulises järjestuses
        Document::factory()->for($category)->create(['title' => 'Teine', 'sort_order' => 1]);
        Document::factory()->for($category)->create(['title' => 'Esimene', 'sort_order' => 2]);

        $this->get('/dokumendid')
            ->assertOk()
            ->assertSee('Õpetused')
            ->assertSeeInOrder(['>E<', 'Esimene', '>T<', 'Teine'], false);
    }

    public function test_category_page_shows_only_its_documents(): void
    {
        $first = Category::factory()->document()->create(['slug' => 'artiklid']);
        $second = Category::factory()->document()->create();
        Document::factory()->for($first)->create(['title' => 'Siin']);
        Document::factory()->for($second)->create(['title' => 'Mujal']);

        $this->get('/dokumendid/artiklid')
            ->assertOk()
            ->assertSee('Siin')
            ->assertDontSee('Mujal');
    }

    public function test_documents_search_finds_by_title_body_and_chapter(): void
    {
        $category = Category::factory()->document()->create();
        Document::factory()->for($category)->create(['title' => 'Palve õpetus']);
        Document::factory()->for($category)->create(['title' => 'Teine', 'body' => '<p>Armu kallis hind</p>']);
        $sermons = Document::factory()->for($category)->create(['title' => 'Jutlused']);
        Chapter::factory()->for($sermons)->create(['title' => 'Halastaja samaarlane']);
        Document::factory()->for($category)->create(['title' => 'Kõrvaline']);

        $this->get('/dokumendid?q=palve')->assertOk()->assertSee('Palve õpetus')->assertDontSee('Kõrvaline');
        $this->get('/dokumendid?q=kallis')->assertSee('Teine')->assertDontSee('Palve õpetus');
        $this->get('/dokumendid?q=samaarlane')->assertSee('Jutlused')->assertDontSee('Kõrvaline');
        $this->get('/dokumendid?q=olematu')->assertSee('Otsingule vastavaid dokumente ei leitud.');
    }

    public function test_documents_search_stays_in_category(): void
    {
        $first = Category::factory()->document()->create(['slug' => 'artiklid']);
        $second = Category::factory()->document()->create();
        Document::factory()->for($first)->create(['title' => 'Palve siin']);
        Document::factory()->for($second)->create(['title' => 'Palve mujal']);

        $this->get('/dokumendid/artiklid?q=palve')
            ->assertOk()
            ->assertSee('Palve siin')
            ->assertDontSee('Palve mujal')
            // Otsinguväli päises saadab otsingu samasse kategooriasse
            ->assertSee('action="'.route('documents.category', 'artiklid').'"', false);
    }

    public function test_document_page_search_targets_documents_section(): void
    {
        Document::factory()->create(['slug' => 'dokument']);

        $this->get('/dokument/dokument')
            ->assertOk()
            ->assertSee('action="'.route('documents.index').'"', false)
            ->assertDontSee('>Haldus</a></li>', false);
    }

    public function test_song_category_slug_is_not_a_document_category(): void
    {
        Category::factory()->song()->create(['slug' => 'joululaulud']);

        $this->get('/dokumendid/joululaulud')->assertNotFound();
    }

    public function test_document_page_shows_content_and_meta(): void
    {
        $document = Document::factory()->create([
            'title' => 'Tere tulemast',
            'slug' => 'tere-tulemast',
            'summary' => 'Lühike kokkuvõte',
            'body' => '<p>Sisu <strong>tekst</strong></p>',
        ]);
        Link::factory()->for($document, 'linkable')->create(['label' => 'Lisalugemine']);

        $this->get('/dokument/tere-tulemast')
            ->assertOk()
            ->assertSee('Tere tulemast')
            ->assertSee('<p>Sisu <strong>tekst</strong></p>', false)
            ->assertSee('<meta name="description" content="Lühike kokkuvõte">', false)
            ->assertSee('Lisalugemine');
    }

    public function test_draft_and_hidden_category_documents_are_hidden_from_guests(): void
    {
        $hidden = Category::factory()->document()->create(['slug' => 'peidetud', 'is_hidden' => true]);
        Document::factory()->draft()->create(['slug' => 'mustand']);
        Document::factory()->for($hidden)->create(['slug' => 'peidetud-dokument']);

        $this->get('/dokument/mustand')->assertNotFound();
        $this->get('/dokument/peidetud-dokument')->assertNotFound();
        $this->get('/dokumendid/peidetud')->assertNotFound();
    }

    public function test_admin_can_preview_draft_and_hidden_documents(): void
    {
        $hidden = Category::factory()->document()->create(['slug' => 'peidetud', 'is_hidden' => true]);
        Document::factory()->draft()->create(['slug' => 'mustand']);
        Document::factory()->for($hidden)->create(['slug' => 'peidetud-dokument', 'title' => 'Peidetud dokument']);

        $this->actingAs(User::factory()->create());

        $this->get('/dokument/mustand')->assertOk()->assertSee('mustand – avalikult nähtamatu');
        $this->get('/dokument/peidetud-dokument')->assertOk()->assertSee('peidetud kategoorias – avalikult nähtamatu');
        $this->get('/dokumendid/peidetud')->assertOk()->assertSee('Peidetud dokument');
    }
}
