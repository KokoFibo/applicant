<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class WebPortalTest extends TestCase
{
    use CreatesTenants;
    use RefreshDatabase;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->company = $this->makeCompany('web', 'localhost');
    }

    public function test_spa_shell_is_served_on_client_routes(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('id="app"', false);

        $this->get('/formulir')
            ->assertOk()
            ->assertSee('id="app"', false);
    }

    public function test_legacy_spa_can_load_tenant_metadata(): void
    {
        $this->getJson('http://localhost/api/tenant')
            ->assertOk()
            ->assertJsonPath('company.code', 'web');
    }

    public function test_applicant_can_save_a_profile_section(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAs($applicant, 'applicant')
            ->putJson('http://localhost/api/profile/pribadi', [
                'nama' => 'Budi Santoso',
                'hp' => '081234567890',
                'telp' => '0217654321',
                'tempat_lahir' => 'Bandung',
                'tgl_lahir' => '1998-04-12',
                'gender' => 'Laki-laki',
                'status_pernikahan' => 'Belum Kawin',
                'golongan_darah' => 'O',
                'agama' => 'Islam',
                'etnis' => 'Sunda',
                'ptkp' => 'TK0',
            ])
            ->assertOk()
            ->assertJsonPath('user.nama', 'Budi Santoso');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Bandung',
        ]);
    }
}
