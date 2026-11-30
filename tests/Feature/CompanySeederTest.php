<?php

namespace Tests\Feature;

use Database\Seeders\CompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_logo_paths_follow_code_and_missing_files_do_not_stop_seeding(): void
    {
        $this->seed(CompanySeeder::class);

        foreach (['factory', 'office', 'sti', 'bai'] as $code) {
            $this->assertDatabaseHas('companies', [
                'code' => $code,
                'logo_path' => "company-logos/{$code}.png",
            ]);
        }
    }
}
