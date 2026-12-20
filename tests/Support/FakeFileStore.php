<?php

namespace Tests\Support;

use App\Services\ApplicantFileStore;

/** Pengganti ApplicantFileStore untuk tes: tidak menyentuh S3, hanya mencatat penghapusan. */
class FakeFileStore extends ApplicantFileStore
{
    /** @var array<int, array{tenant_code:string,path:string,binary:string,extension:string}> */
    public array $stored = [];

    /** @var string[] */
    public array $deleted = [];

    public function put(string $tenantCode, string $applicantId, string $type, string $binary, string $extension = 'webp'): string
    {
        $path = "Applicants/{$tenantCode}/{$applicantId}/{$type}-test.{$extension}";
        $this->stored[] = [
            'tenant_code' => $tenantCode,
            'path' => $path,
            'binary' => $binary,
            'extension' => $extension,
        ];

        return $path;
    }

    public function url(string $tenantCode, string $path): string
    {
        return 'https://files.test/' . $path;
    }

    public function delete(string $tenantCode, string $path): void
    {
        $this->deleted[] = $path;
    }

    public function get(string $tenantCode, string $path): string
    {
        foreach ($this->stored as $file) {
            if ($file['tenant_code'] === $tenantCode && $file['path'] === $path) {
                return $file['binary'];
            }
        }

        return '';
    }
}
