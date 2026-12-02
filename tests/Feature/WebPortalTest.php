<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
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

    private function personalPayload(array $overrides = []): array
    {
        return array_merge([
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
        ], $overrides);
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
            ->putJson('http://localhost/api/profile/pribadi', $this->personalPayload([
                'no_npwp' => '0123456789012345',
                'nomor_rekening' => '001234567890123',
            ]))
            ->assertOk()
            ->assertJsonPath('user.nama', 'Budi Santoso')
            ->assertJsonPath('user.no_npwp', '0123456789012345')
            ->assertJsonPath('user.nama_bank', 'BRI')
            ->assertJsonPath('user.nomor_rekening', '001234567890123');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Bandung',
            'no_npwp' => '0123456789012345',
            'nama_bank' => 'BRI',
            'nomor_rekening' => '001234567890123',
        ]);
    }

    public function test_bank_and_account_are_optional_when_saving_personal_data(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/pribadi', $this->personalPayload())
            ->assertOk()
            ->assertJsonPath('user.no_npwp', null)
            ->assertJsonPath('user.nomor_rekening', null);

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'no_npwp' => null,
            'nama_bank' => null,
            'nomor_rekening' => null,
        ]);
    }

    #[DataProvider('invalidBriAccounts')]
    public function test_bri_account_must_contain_exactly_fifteen_digits(string $account): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/pribadi', $this->personalPayload([
                'nomor_rekening' => $account,
            ]))
            ->assertUnprocessable()
            ->assertJsonPath('errors.nomor_rekening.0', 'Nomor rekening harus 15 digit angka.');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'nomor_rekening' => null,
        ]);
    }

    public static function invalidBriAccounts(): array
    {
        return [
            'fourteen digits' => ['12345678901234'],
            'sixteen digits' => ['1234567890123456'],
            'non numeric' => ['1234567890123AB'],
        ];
    }

    #[DataProvider('invalidNpwpNumbers')]
    public function test_npwp_must_contain_sixteen_digits_when_filled(string $npwp): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/pribadi', $this->personalPayload([
                'no_npwp' => $npwp,
            ]))
            ->assertUnprocessable()
            ->assertJsonPath('errors.no_npwp.0', 'Nomor NPWP harus 16 digit angka.');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'no_npwp' => null,
        ]);
    }

    public static function invalidNpwpNumbers(): array
    {
        return [
            'fifteen digits' => ['012345678901234'],
            'seventeen digits' => ['01234567890123456'],
            'non numeric' => ['01234567890123AB'],
        ];
    }

    public function test_applicant_bank_is_derived_from_the_account_number(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/pribadi', $this->personalPayload([
                'nama_bank' => 'BCA',
                'nomor_rekening' => '001234567890123',
            ]))
            ->assertOk()
            ->assertJsonPath('user.nama_bank', 'BRI');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'nama_bank' => 'BRI',
            'nomor_rekening' => '001234567890123',
        ]);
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

    #[DataProvider('invalidKtpNumbers')]
    public function test_ktp_number_must_contain_sixteen_digits(string $identityNumber): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/identitas', [
                'jenis_identitas' => 'KTP',
                'no_identitas' => $identityNumber,
                'alamat_identitas' => 'Jl. Merdeka No. 1',
                'alamat_tinggal_sekarang' => 'Jl. Sudirman No. 10',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.no_identitas.0', 'Nomor KTP harus tepat 16 digit angka.');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'no_identitas' => null,
        ]);
    }

    public static function invalidKtpNumbers(): array
    {
        return [
            'fifteen digits' => ['327301050595000'],
            'seventeen digits' => ['32730105059500012'],
            'non numeric' => ['327301050595000A'],
        ];
    }

    public function test_passport_number_remains_alphanumeric(): void
    {
        $applicant = $this->makeApplicant($this->company);

        $this->actingAsApplicant($applicant)
            ->putJson('http://localhost/api/profile/identitas', [
                'jenis_identitas' => 'Passport',
                'no_identitas' => 'A1234567',
                'alamat_identitas' => 'Jl. Merdeka No. 1',
                'alamat_tinggal_sekarang' => 'Jl. Sudirman No. 10',
            ])
            ->assertOk()
            ->assertJsonPath('user.no_identitas', 'A1234567');

        $this->assertDatabaseHas('applicantdatas', [
            'id' => $applicant->id,
            'no_identitas' => 'A1234567',
        ]);
    }
}
