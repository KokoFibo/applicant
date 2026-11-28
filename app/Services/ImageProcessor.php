<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class ImageProcessor
{
    /**
     * Baca gambar, koreksi orientasi EXIF, perkecil (tidak pernah diperbesar),
     * lalu simpan sebagai WebP. Metadata asli (termasuk lokasi GPS) hilang
     * karena gambar di-encode ulang.
     */
    public function toWebp(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;

        $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
        if (! $info || ! in_array($info[2], $allowed, true)) {
            throw ValidationException::withMessages(['file' => 'File harus berupa gambar JPG, PNG, atau WebP.']);
        }
        if ($info[0] * $info[1] > (int) config('applicant.image.max_pixels')) {
            throw ValidationException::withMessages(['file' => 'Resolusi gambar terlalu besar. Perkecil gambar lalu coba lagi.']);
        }

        try {
            $source = match ($info[2]) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($path),
                IMAGETYPE_PNG => imagecreatefrompng($path),
                IMAGETYPE_WEBP => imagecreatefromwebp($path),
            };
            if (! $source) {
                throw new \RuntimeException('Gambar tidak dapat dibuka.');
            }

            $sourceWidth = imagesx($source);
            $sourceHeight = imagesy($source);
            $maxWidth = (int) config('applicant.image.max_width');
            $maxHeight = (int) config('applicant.image.max_height');
            $scale = min(1, $maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
            $width = max(1, (int) round($sourceWidth * $scale));
            $height = max(1, (int) round($sourceHeight * $scale));
            $target = imagecreatetruecolor($width, $height);

            imagealphablending($target, false);
            imagesavealpha($target, true);
            $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
            imagefilledrectangle($target, 0, 0, $width, $height, $transparent);
            imagealphablending($target, true);
            imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

            ob_start();
            imagewebp($target, null, (int) config('applicant.image.quality'));
            $binary = (string) ob_get_clean();
            imagedestroy($source);
            imagedestroy($target);

            return $binary;
        } catch (\Throwable $e) {
            report($e);
            // Saat APP_DEBUG=true, tampilkan penyebab teknisnya agar mudah ditelusuri (jangan aktifkan di produksi).
            $detail = config('app.debug') ? ' [' . class_basename($e) . ': ' . $e->getMessage() . ']' : '';
            throw ValidationException::withMessages(['file' => 'Gambar tidak dapat diproses. Coba gunakan file lain.' . $detail]);
        }
    }
}
