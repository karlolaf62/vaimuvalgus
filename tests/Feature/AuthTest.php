<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_in_estonian(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Sisselogimine')
            ->assertSee('Logi sisse');
    }

    public function test_registration_and_password_reset_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/password/reset')->assertNotFound();
    }

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_log_in_and_see_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'turvaline-parool']);

        $this->post('/login', ['email' => $user->email, 'password' => 'turvaline-parool'])
            ->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Töölaud');
    }

    public function test_wrong_password_shows_estonian_error(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'vale-parool'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Sisestatud andmed ei ole õiged.']);
    }

    public function test_logged_in_user_visiting_login_is_redirected_to_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/admin');
    }

    public function test_footer_has_admin_link_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_assets_are_loaded_from_vendor_and_build_folders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('vendor/bootstrap/css/bootstrap.min.css', false)
            ->assertSee('build/style/app.css', false)
            ->assertSee('build/js/app.js', false)
            ->assertDontSee('@vite', false);
    }
}
