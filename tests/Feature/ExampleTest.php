<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanyDomain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $company = Company::create([
            'code' => 'test',
            'name' => 'PT Pengujian',
            'primary_color' => '#0F766E',
        ]);
        CompanyDomain::create([
            'tenant_id' => $company->id,
            'domain' => 'localhost',
        ]);

        $response = $this->get('/');

        $response->assertOk()->assertSee('id="app"', false);
    }

    public function test_search_engines_and_ai_crawlers_are_blocked_for_the_spa(): void
    {
        $header = 'noindex, nofollow, noarchive, nosnippet, noimageindex, notranslate, noai, noimageai';

        foreach (['/', '/formulir', '/dokumen'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertHeader('X-Robots-Tag', $header)
                ->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex, notranslate, noai, noimageai">', false);
        }

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString("User-agent: *\nDisallow: /", $robots);
        $this->assertStringContainsString("User-agent: GPTBot\nDisallow: /", $robots);
        $this->assertStringContainsString("User-agent: ClaudeBot\nDisallow: /", $robots);
        $this->assertStringContainsString("User-agent: CCBot\nDisallow: /", $robots);
    }
}
