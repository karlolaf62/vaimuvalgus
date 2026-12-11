<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\Song;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LinkIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_icon_is_set_on_save_and_updated_when_url_changes(): void
    {
        $link = Link::factory()->create(['url' => 'https://www.youtube.com/watch?v=abc']);
        $this->assertDatabaseHas('links', ['id' => $link->id, 'icon' => 'youtube']);

        $link->update(['url' => 'https://musescore.com/user/1/scores/2']);
        $this->assertSame('music-note-beamed', $link->fresh()->icon);
    }

    public function test_pdf_file_gets_pdf_icon(): void
    {
        $link = Link::factory()->file()->create();

        $this->assertSame('file-earmark-pdf', $link->fresh()->icon);
    }

    public function test_song_page_shows_link_icon(): void
    {
        $song = Song::factory()->create(['slug' => 'laul']);
        Link::factory()->for($song, 'linkable')->create(['label' => 'Video', 'url' => 'https://youtu.be/abc']);

        $this->get('/laul/laul')
            ->assertOk()
            ->assertSee('<i class="bi bi-youtube" aria-hidden="true"></i><span>Video</span>', false)
            ->assertSee('bootstrap-icons', false);
    }

    public function test_command_fills_missing_icons(): void
    {
        $link = Link::factory()->create(['url' => 'https://vimeo.com/123']);
        DB::table('links')->update(['icon' => null]);

        $this->artisan('links:icons')->assertExitCode(0);

        $this->assertSame('vimeo', $link->fresh()->icon);
    }
}
