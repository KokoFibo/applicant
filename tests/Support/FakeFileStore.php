<?php

namespace Tests\Support;

use App\Services\ApplicantFileStore;

/** Pengganti ApplicantFileStore untuk tes: tidak menyentuh S3, hanya mencatat penghapusan. */
class FakeFileStore extends ApplicantFileStore
{
    /** @var array<int, array{path:string,binary:string,extension:string}> */
    public array $stored = [];

    /** @var string[] */
    public array $deleted = [];

    public function put(string $companyCode, string $applicantId, string $type, string $binary, string $extension = 'webp'): string
    {
        $folder = self::storageFolder($companyCode);
        $path = "Applicants/{$folder}/{$applicantId}/{$type}-test.{$extension}";
        $this->stored[] = compact('path', 'binary', 'extension');

        return $path;
    }

    public function url(string $path): string
    {
        return 'https://files.test/' . $path;
    }

    public function delete(string $path): void
    {
        $this->deleted[] = $path;
    }

    public function get(string $path): string
    {
        foreach ($this->stored as $file) {
            if ($file['path'] === $path) {
                return $file['binary'];
            }
        }

        return '';
    }
}
