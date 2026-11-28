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
            'company_id' => $company->id,
            'domain' => 'localhost',
        ]);

        $response = $this->get('/');

        $response->assertOk()->assertSee('id="app"', false);
    }
}
