<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleAnalyticsTagTest extends TestCase
{
    public function test_lp_does_not_render_ga4_tag_when_measurement_id_is_empty(): void
    {
        config(['services.ga.measurement_id' => null]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('googletagmanager.com/gtag/js', false);
        $response->assertDontSee("gtag('config'", false);
    }

    public function test_lp_renders_ga4_tag_when_measurement_id_is_configured(): void
    {
        config(['services.ga.measurement_id' => 'G-TEST123456']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123456', false);
        $response->assertSee('gtag(\'config\', "G-TEST123456")', false);
    }

    public function test_signup_page_renders_ga4_tag_only_when_configured(): void
    {
        config(['services.ga.measurement_id' => '']);

        $this->get('/signup')
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false);

        config(['services.ga.measurement_id' => 'G-TEST123456']);

        $this->get('/signup')
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123456', false);
    }

    public function test_whitepaper_renders_ga4_tag_only_when_configured(): void
    {
        config(['services.ga.measurement_id' => '']);

        $this->get('/whitepaper')
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false);

        config(['services.ga.measurement_id' => 'G-TEST123456']);

        $this->get('/whitepaper')
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123456', false);
    }
}
