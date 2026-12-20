<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_return_ok_in_english(): void
    {
        $routes = [
            '/', '/about', '/services', '/success-stories', '/blog', '/contact', '/book', '/case-tracker',
            '/legal/privacy', '/legal/terms', '/legal/disclaimer', '/sitemap.xml', '/robots.txt',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_every_country_and_program_page_returns_ok(): void
    {
        foreach (Country::query()->pluck('slug') as $slug) {
            $this->get('/countries/'.$slug)->assertOk();
        }

        foreach (Program::query()->pluck('slug') as $slug) {
            $this->get('/programs/'.$slug)->assertOk();
            $this->get('/eligibility/'.$slug)->assertOk();
        }
    }

    public function test_every_blog_post_returns_ok(): void
    {
        foreach (\App\Models\Post::query()->pluck('slug') as $slug) {
            $this->get('/blog/'.$slug)->assertOk();
        }
    }

    public function test_urdu_locale_switch_renders_rtl(): void
    {
        $this->get('/lang/ur')->assertRedirect('http://localhost/ur');

        $response = $this->get('/ur');
        $response->assertOk();
        $response->assertSee('dir="rtl"', false);
    }
}
