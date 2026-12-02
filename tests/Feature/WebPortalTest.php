<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/pribadi', [
                'nama' => 'Budi Santoso',
                'nama_ibu_kandung' => 'Siti Aminah',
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

        $rawApplicant = DB::table('applicantdatas')->where('id', $applicant->id)->first();

        $this->assertSame('Siti Aminah', $rawApplicant->nama_ibu_kandung);
    }

    public function test_mother_name_is_required_when_saving_personal_data(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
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
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nama_ibu_kandung')
            ->assertJsonPath('errors.nama_ibu_kandung.0', 'Nama ibu kandung wajib diisi.');
    }

    public function test_identity_number_is_stored_as_plaintext(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/identitas', [
                'jenis_identitas' => 'KTP',
                'no_identitas' => '3273010505950001',
                'alamat_identitas' => 'Jl. Merdeka No. 1',
                'alamat_tinggal_sekarang' => 'Jl. Sudirman No. 10',
            ])
            ->assertOk()
            ->assertJsonPath('user.no_identitas', '3273010505950001');

        $rawApplicant = DB::table('applicantdatas')->where('id', $applicant->id)->first();

        $this->assertSame('3273010505950001', $rawApplicant->no_identitas);
        $this->assertSame('3273010505950001', $applicant->fresh()->no_identitas);
    }
}
