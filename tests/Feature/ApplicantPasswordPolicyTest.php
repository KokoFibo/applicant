<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class ApplicantPasswordPolicyTest extends TestCase
{
    use CreatesTenants;
    use RefreshDatabase;

    private function register(string $email, string $password)
    {
        return $this->postJson('http://alpha.test/api/register', [
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ]);
    }

    public function test_registration_enforces_the_stricter_password_policy(): void
    {
        Notification::fake();
        $this->makeCompany('alpha', 'alpha.test');

        foreach ([
            'Abcdef12',
            'abcdefgh12',
            'ABCDEFGH12',
            'Abcdefghij',
            'Password123',
        ] as $password) {
            $this->register('policy@mail.test', $password)
                ->assertStatus(422)
                ->assertJsonValidationErrors('password');
        }

        $this->register('policy@mail.test', 'MelatiKerja7')
            ->assertCreated();
    }

    public function test_password_cannot_contain_the_registration_email(): void
    {
        Notification::fake();
        $this->makeCompany('alpha', 'alpha.test');

        $this->register('siti.rahma@mail.test', 'SitiRahma12')
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');
    }

    public function test_reset_password_cannot_contain_the_applicant_name(): void
    {
        $company = $this->makeCompany('alpha', 'alpha.test');
        $user = $this->makeApplicant($company, 'budi@mail.test', password: 'OldPass123');
        $user->forceFill(['nama' => 'Budi Santoso'])->save();

        $token = str_repeat('a', 64);
        DB::table('applicant_password_resets')->insert([
            'applicant_data_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'created_at' => now(),
        ]);

        $this->postJson('http://alpha.test/api/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'BudiSantoso9',
            'password_confirmation' => 'BudiSantoso9',
        ])->assertStatus(422)->assertJsonValidationErrors('password');

        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
    }
}
