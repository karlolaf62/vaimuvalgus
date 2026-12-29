<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Privaatsuse ja autoriõiguse leht ning küpsiste nõusoleku dialoog
class PublicInfoPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_info_pages_show_site_owner_contact(): void
    {
        config(['site.owner' => 'MTÜ Näidis', 'site.email' => 'info@example.ee']);

        $this->get('/privaatsus')->assertOk()
            ->assertSee('Privaatsus ja küpsised')
            ->assertSee('MTÜ Näidis')
            ->assertSee('mailto:info@example.ee', false);

        $this->get('/autorioigus')->assertOk()
            ->assertSee('teistele õiguste')
            ->assertSee('mailto:info@example.ee', false);
    }

    public function test_info_pages_work_without_contact(): void
    {
        config(['site.owner' => null, 'site.email' => null]);

        $this->get('/privaatsus')->assertOk()->assertDontSee('mailto:', false);
        $this->get('/autorioigus')->assertOk()->assertDontSee('mailto:', false);
    }

    public function test_public_page_has_consent_dialog_and_no_google_script(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('id="cookie-consent"', false)
            ->assertSee('data-consent="granted"', false)
            ->assertSee('data-consent="denied"', false)
            ->assertSee('data-cookie-settings', false)
            ->assertSee(route('privacy'), false)
            ->assertSee(route('copyright'), false)
            // Google'i skripti tohib laadida ainult cookie-consent.js pärast nõusolekut
            ->assertDontSee('googletagmanager.com', false)
            // Ikoonid tulevad saidi enda serverist, mitte CDN-ist
            ->assertSee('vendor/bootstrap-icons/bootstrap-icons.min.css', false)
            ->assertDontSee('cdn.jsdelivr.net', false);
    }

    public function test_admin_login_page_keeps_working(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('googletagmanager.com', false);
    }
}
