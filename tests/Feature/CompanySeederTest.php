<?php

namespace Tests\Feature;

use Database\Seeders\CompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_logo_paths_follow_code_and_missing_files_do_not_stop_seeding(): void
    {
        $this->seed(CompanySeeder::class);

        foreach (['factoryv2', 'officev2', 'stiv2', 'baiv2'] as $code) {
            $this->assertDatabaseHas('tenants', [
                'code' => $code,
                'logo_path' => "{$code}-logos.png",
            ]);
        }
    }
}
