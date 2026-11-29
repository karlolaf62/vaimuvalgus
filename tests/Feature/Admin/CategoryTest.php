<?php

namespace Tests\Feature\Admin;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Document;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_guest_cannot_open_categories(): void
    {
        auth()->logout();

        $this->get('/admin/categories')->assertRedirect('/login');
    }

    public function test_index_lists_categories_and_filters_by_type(): void
    {
        Category::factory()->document()->create(['name' => 'Artiklid']);
        Category::factory()->song()->create(['name' => 'Jõululaulud']);

        $this->get('/admin/categories')
            ->assertOk()
            ->assertSee('Artiklid')
            ->assertSee('Jõululaulud');

        $this->get('/admin/categories?type=song')
            ->assertOk()
            ->assertSee('Jõululaulud')
            ->assertDontSee('Artiklid');
    }

    public function test_create_form_preselects_type_from_filter(): void
    {
        $this->get('/admin/categories/create?type=song')
            ->assertOk()
            ->assertSee('<option value="song" selected', false);
    }

    public function test_category_can_be_created_with_generated_slug(): void
    {
        $this->post('/admin/categories', [
            'type' => 'song',
            'name' => 'Ülistuslaulud',
            'slug' => '',
            'sort_order' => '',
        ])->assertRedirect('/admin/categories?type=song')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'type' => 'song',
            'name' => 'Ülistuslaulud',
            'slug' => 'ulistuslaulud',
            'sort_order' => 0,
        ]);
    }

    public function test_slug_must_be_valid_and_unique_within_type(): void
    {
        Category::factory()->document()->create(['slug' => 'artiklid']);

        // Sama lühinimi samas liigis ei ole lubatud
        $this->post('/admin/categories', ['type' => 'document', 'name' => 'Teine', 'slug' => 'artiklid'])
            ->assertSessionHasErrors('slug');

        // Teises liigis on lubatud
        $this->post('/admin/categories', ['type' => 'song', 'name' => 'Artiklid', 'slug' => 'artiklid'])
            ->assertSessionHasNoErrors();

        // Vale vorming
        $this->post('/admin/categories', ['type' => 'document', 'name' => 'Kolmas', 'slug' => 'Täpitähed ja tühik'])
            ->assertSessionHasErrors('slug');
    }

    public function test_required_fields_are_validated_in_estonian(): void
    {
        $this->post('/admin/categories', ['type' => 'wrong', 'name' => ''])
            ->assertSessionHasErrors([
                'type' => 'Valitud liik on sobimatu.',
                'name' => 'nimi on kohustuslik.',
            ]);
    }

    public function test_category_can_be_updated(): void
    {
        $category = Category::factory()->document()->create(['name' => 'Vana', 'slug' => 'vana']);

        $this->put("/admin/categories/{$category->id}", [
            'type' => 'document',
            'name' => 'Uus nimi',
            'slug' => 'uus-nimi',
            'sort_order' => 5,
        ])->assertRedirect('/admin/categories?type=document');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Uus nimi', 'slug' => 'uus-nimi', 'sort_order' => 5]);
    }

    public function test_type_cannot_be_changed_when_category_has_content(): void
    {
        $category = Category::factory()->document()->create();
        Document::factory()->for($category)->create();

        $this->put("/admin/categories/{$category->id}", [
            'type' => 'song',
            'name' => $category->name,
            'slug' => $category->slug,
        ])->assertSessionHasErrors('type');

        $this->assertSame(CategoryType::Document, $category->fresh()->type);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->song()->create();

        $this->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories?type=song')
            ->assertSessionHas('status');

        $this->assertModelMissing($category);
    }

    public function test_category_can_be_hidden_and_shown(): void
    {
        $this->post('/admin/categories', ['type' => 'song', 'name' => 'Uued laulud', 'is_hidden' => '1'])
            ->assertSessionHasNoErrors();

        $category = Category::sole();
        $this->assertTrue($category->is_hidden);

        $this->get('/admin/categories')->assertSee('peidetud');

        $this->put("/admin/categories/{$category->id}", [
            'type' => 'song',
            'name' => 'Uued laulud',
            'slug' => $category->slug,
            'is_hidden' => '0',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($category->fresh()->is_hidden);
    }

    public function test_edit_page_offers_delete_only_for_empty_category(): void
    {
        $empty = Category::factory()->song()->create();
        $full = Category::factory()->song()->create();
        Song::factory()->for($full)->count(2)->create();

        $this->get("/admin/categories/{$empty->id}/edit")
            ->assertOk()
            ->assertSee('Kustuta kategooria</button>', false);

        $this->get("/admin/categories/{$full->id}/edit")
            ->assertOk()
            ->assertSee('2 laulu')
            ->assertDontSee('Kustuta kategooria</button>', false);
    }

    public function test_category_with_content_cannot_be_deleted(): void
    {
        $category = Category::factory()->song()->create();
        Song::factory()->for($category)->create();

        $this->from('/admin/categories')
            ->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('error');

        $this->assertModelExists($category);
    }
}
