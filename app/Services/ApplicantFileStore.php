<?php

namespace App\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicantFileStore
{
    /** @var array<string, string> */
    private const BUCKET_NAMES = [
        'officev2' => 'officeyfv2',
    ];

    /** @var array<string, Filesystem> */
    private array $disks = [];

    public function bucketName(string $tenantCode): string
    {
        return self::BUCKET_NAMES[$tenantCode] ?? $tenantCode;
    }

    public function disk(string $tenantCode): Filesystem
    {
        // Disk dibuat dengan 'throw' => true agar penyebab asli (kunci AWS salah, bucket tidak ada,
        // izin folder, dst.) muncul di log dan tidak berhenti sebagai "false" yang tidak jelas.
        if (! isset($this->disks[$tenantCode])) {
            $name = config('applicant.file_disk');
            $conf = config("filesystems.disks.{$name}");
            if (! is_array($conf)) {
                throw new \RuntimeException("Disk penyimpanan \"{$name}\" tidak ada di config/filesystems.php.");
            }
            $this->disks[$tenantCode] = Storage::build(array_merge($conf, [
                'bucket' => $this->bucketName($tenantCode),
                'throw' => true,
            ]));
        }

        return $this->disks[$tenantCode];
    }

    /** Simpan biner gambar/PDF. Nama file acak agar tidak bisa ditebak. Mengembalikan path. */
    public function put(string $tenantCode, string $applicantId, string $type, string $binary, string $extension = 'webp'): string
    {
        $extension = in_array(strtolower($extension), ['webp', 'pdf'], true) ? strtolower($extension) : 'webp';
        $path = "Applicants/{$tenantCode}/{$applicantId}/{$type}-" . Str::lower(Str::random(20)) . ".{$extension}";

        // ACL hanya dikirim untuk mode 'public'. Mode 'private' dan 'public-policy' tidak mengirim ACL,
        // sehingga juga cocok untuk bucket S3 baru yang ACL-nya dinonaktifkan (bawaan AWS).
        $options = config('applicant.file_visibility') === 'public' ? ['visibility' => 'public'] : [];

        $ok = $this->disk($tenantCode)->put($path, $binary, $options);
        if (! $ok) {
            throw new \RuntimeException('Gagal menyimpan file ke penyimpanan.');
        }

        return $path;
    }

    public function delete(string $tenantCode, string $path): void
    {
        $this->disk($tenantCode)->delete($path);
    }

    public function get(string $tenantCode, string $path): string
    {
        return (string) $this->disk($tenantCode)->get($path);
    }

    public function url(string $tenantCode, string $path): string
    {
        if (config('applicant.file_visibility') === 'private') {
            return $this->disk($tenantCode)->temporaryUrl($path, now()->addMinutes(10));
        }

        return $this->disk($tenantCode)->url($path);
    }
}
