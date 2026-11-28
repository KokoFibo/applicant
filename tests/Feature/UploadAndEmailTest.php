<?php

namespace Tests\Feature;

use App\Models\Applicantfile;
use App\Notifications\ResetApplicantPassword;
use App\Services\ApplicantFileStore;
use App\Support\CompanyContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\Concerns\CreatesTenants;
use Tests\Support\FakeFileStore;
use Tests\TestCase;

class UploadAndEmailTest extends TestCase
{
    use CreatesTenants;
    use RefreshDatabase;

    public function test_pdf_document_is_stored_without_image_conversion(): void
    {
        $company = $this->makeCompany('alpha', 'alpha.test');
        $user = $this->makeApplicant($company, 'pelamar@mail.test');
        $store = new FakeFileStore();
        $this->app->instance(ApplicantFileStore::class, $store);

        $response = $this->actingAs($user, 'applicant')->post(
            'http://alpha.test/api/documents',
            [
                'type' => 'ktp',
                'file' => UploadedFile::fake()->createWithContent(
                    'identitas.pdf',
                    "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF",
                ),
            ],
            ['Accept' => 'application/json'],
        );

        $response->assertCreated()->assertJsonPath('file.is_pdf', true);
        $this->assertStringEndsWith('/view', $response->json('file.url'));
        $record = Applicantfile::where('id_karyawan', $user->applicant_id)->firstOrFail();

        $this->assertStringEndsWith('.pdf', $record->filename);
        $this->assertSame('pdf', $store->stored[0]['extension']);

        $this->actingAs($user, 'applicant')
            ->get('http://alpha.test' . $response->json('file.url'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename="identitas.pdf"');
    }

    public function test_password_reset_email_keeps_selected_chinese_locale(): void
    {
        Notification::fake();
        $company = $this->makeCompany('alpha', 'alpha.test');
        $user = $this->makeApplicant($company, 'pelamar@mail.test');

        $this->postJson('http://alpha.test/api/forgot-password', [
            'email' => $user->email,
            'locale' => 'zh-CN',
        ])->assertStatus(202);

        Notification::assertSentTo(
            $user,
            ResetApplicantPassword::class,
            fn (ResetApplicantPassword $notification) => $notification->emailLocale === 'zh-CN',
        );
    }

    public function test_custom_password_reset_email_template_renders_chinese_copy(): void
    {
        $html = view('reset-password-email', [
            'copy' => [
                'locale' => 'zh-CN',
                'subject' => '重置密码',
                'preheader' => '您收到了一条密码重置请求。',
                'eyebrow' => '账户安全',
                'heading' => '重置您的密码',
                'greeting' => '您好，',
                'intro' => '点击下方按钮设置新密码。',
                'action' => '设置新密码',
                'expiry_title' => '链接 60 分钟内有效',
                'expiry_text' => '此链接只能使用一次。',
                'ignore_title' => '不是您发起的操作？',
                'ignore_text' => '请忽略此邮件。',
                'fallback' => '请复制以下链接。',
                'privacy' => '此邮件由系统自动发送。',
                'rights' => '保留所有权利。',
            ],
            'companyName' => 'PT Contoh',
            'logoUrl' => null,
            'primaryColor' => '#C42A27',
            'resetUrl' => 'https://alpha.test/reset-password?token=test',
            'year' => 2026,
        ])->render();

        $this->assertStringContainsString('重置您的密码', $html);
        $this->assertStringContainsString('PT Contoh', $html);
        $this->assertStringContainsString('https://alpha.test/reset-password?token=test', $html);
    }

    public function test_password_reset_notification_builds_custom_mail_message(): void
    {
        $company = $this->makeCompany('alpha', 'alpha.test');
        $user = $this->makeApplicant($company, 'pelamar@mail.test');
        $this->app->make(CompanyContext::class)->set($company);

        $message = (new ResetApplicantPassword(str_repeat('a', 64), 'id'))->toMail($user);

        $this->assertInstanceOf(MailMessage::class, $message);
        $this->assertStringContainsString('Atur ulang password', $message->subject);
    }
}
