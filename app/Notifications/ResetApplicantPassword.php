<?php

namespace App\Notifications;

use App\Support\CompanyContext;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetApplicantPassword extends Notification
{
    public const EXPIRE_MINUTES = 60;

    public function __construct(public string $token, public string $emailLocale = 'id')
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $context = app(CompanyContext::class);
        $company = $context->get();
        $baseUrl = rtrim($context->baseUrl(), '/');
        $url = $baseUrl . '/reset-password?' . http_build_query([
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);
        $minutes = self::EXPIRE_MINUTES;
        $isChinese = $this->emailLocale === 'zh-CN';
        $logoUrl = $company->logoUrl() ? $baseUrl . $company->logoUrl() : null;

        $copy = $isChinese ? [
            'locale' => 'zh-CN',
            'subject' => '重置密码',
            'preheader' => '您收到了一条密码重置请求。',
            'eyebrow' => '账户安全',
            'heading' => '重置您的密码',
            'greeting' => '您好，',
            'intro' => '我们收到了重置您账户密码的请求。点击下方按钮设置新密码。',
            'action' => '设置新密码',
            'expiry_title' => "链接 {$minutes} 分钟内有效",
            'expiry_text' => '出于安全考虑，此链接只能使用一次。如已过期，请重新申请。',
            'ignore_title' => '不是您发起的操作？',
            'ignore_text' => '请忽略此邮件。您的密码不会发生变化，账户仍然安全。',
            'fallback' => '如果按钮无法使用，请复制以下链接到浏览器：',
            'privacy' => '此邮件由系统自动发送，请勿直接回复。',
            'rights' => '保留所有权利。',
        ] : [
            'locale' => 'id',
            'subject' => 'Atur ulang password',
            'preheader' => 'Permintaan pengaturan ulang password diterima.',
            'eyebrow' => 'Keamanan akun',
            'heading' => 'Atur ulang password Anda',
            'greeting' => 'Halo,',
            'intro' => 'Kami menerima permintaan untuk mengatur ulang password akun Anda. Klik tombol di bawah untuk membuat password baru.',
            'action' => 'Buat password baru',
            'expiry_title' => "Tautan berlaku {$minutes} menit",
            'expiry_text' => 'Demi keamanan, tautan ini hanya dapat digunakan sekali. Jika kedaluwarsa, ajukan tautan baru.',
            'ignore_title' => 'Bukan Anda yang meminta?',
            'ignore_text' => 'Abaikan email ini. Password Anda tidak berubah dan akun tetap aman.',
            'fallback' => 'Jika tombol tidak berfungsi, salin tautan berikut ke browser:',
            'privacy' => 'Email ini dikirim otomatis. Jangan membalas email ini.',
            'rights' => 'Seluruh hak dilindungi.',
        ];

        $plainText = implode("\n\n", [
            "{$copy['greeting']}\n{$copy['intro']}",
            "{$copy['action']}: {$url}",
            "{$copy['expiry_title']}\n{$copy['expiry_text']}",
            "{$copy['ignore_title']}\n{$copy['ignore_text']}",
            "{$copy['privacy']}\n{$company->name} © " . now()->year,
        ]);

        return (new MailMessage)
            ->subject($copy['subject'] . ' - ' . $company->name)
            ->view('reset-password-email', [
                'copy' => $copy,
                'companyName' => $company->name,
                'logoUrl' => $logoUrl,
                'primaryColor' => $company->primary_color ?: '#C42A27',
                'resetUrl' => $url,
                'expiresMinutes' => $minutes,
                'year' => now()->year,
            ])
            ->text($plainText);
    }
}
