<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Arac fotograflarinin guvenli yuklenmesi, boyutlandirilmasi ve WebP'ye
 * cevrilmesinden sorumludur.
 *
 * Guvenlik yaklasimi:
 *  - Uzantiya degil, finfo ile tespit edilen gercek MIME turune guvenilir.
 *  - Dosya GD ile yeniden encode edilir; bu, orijinal dosyanin sonuna
 *    eklenmis olabilecek calistirilabilir/polyglot iceriklerin tamamen
 *    atilmasini saglar (cikti sifirdan uretilen bir goruntudur).
 *  - Dosya adlari rastgele uretilir, kullanicidan gelen isim hic kullanilmaz.
 *  - Uretilen dosyalar her zaman .webp uzantisiyla kaydedilir.
 */
final class ImageUploadService
{
    private const MAX_BYTES = 8 * 1024 * 1024; // 8 MB

    /** @var array<string, true> */
    private const ALLOWED_MIME = [
        'image/jpeg' => true,
        'image/png' => true,
        'image/webp' => true,
    ];

    /** Uretilecek boyutlar: suffix => maksimum genislik (px) */
    private const VARIANTS = [
        'large' => 1920,
        'medium' => 900,
        'small' => 400,
    ];

    private const WEBP_QUALITY = 82;

    /**
     * @param array{tmp_name:string, error:int, size:int} $file $_FILES['...'] elemani
     * @return string Yuklenen gorselin klasor+dosya-adi-govdesi (uzanti/boyut soneki olmadan)
     */
    public static function storeVehiclePhoto(array $file, int $vehicleId): string
    {
        self::assertValidUpload($file);

        $mime = self::detectMime($file['tmp_name']);
        if (!isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Desteklenmeyen gorsel turu. Yalnizca JPEG, PNG veya WebP kabul edilir.');
        }

        if (!extension_loaded('gd')) {
            throw new RuntimeException('Sunucuda GD eklentisi etkin degil, gorsel islenemiyor.');
        }

        $source = self::createImageResource($file['tmp_name'], $mime);

        $relativeDir = 'vehicles/' . $vehicleId;
        $absoluteDir = BASE_PATH . '/public/uploads/' . $relativeDir;
        if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0755, true) && !is_dir($absoluteDir)) {
            throw new RuntimeException('Yukleme klasoru olusturulamadi.');
        }

        $basename = bin2hex(random_bytes(8));

        foreach (self::VARIANTS as $suffix => $maxWidth) {
            $resized = self::resizeImage($source, $maxWidth);
            $destPath = $absoluteDir . '/' . $basename . '_' . $suffix . '.webp';

            if (!imagewebp($resized, $destPath, self::WEBP_QUALITY)) {
                imagedestroy($resized);
                imagedestroy($source);

                throw new RuntimeException('Gorsel kaydedilemedi.');
            }

            imagedestroy($resized);
        }

        imagedestroy($source);

        return $relativeDir . '/' . $basename;
    }

    /**
     * @param array{tmp_name:string, error:int, size:int} $file
     * @return string Yuklenen logonun goreli yolu (public/uploads altinda)
     */
    public static function storeBrandingLogo(array $file): string
    {
        self::assertValidUpload($file);

        $mime = self::detectMime($file['tmp_name']);
        if (!isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Desteklenmeyen gorsel turu. Yalnizca JPEG, PNG veya WebP kabul edilir.');
        }

        if (!extension_loaded('gd')) {
            throw new RuntimeException('Sunucuda GD eklentisi etkin degil, gorsel islenemiyor.');
        }

        $source = self::createImageResource($file['tmp_name'], $mime);

        $relativeDir = 'branding';
        $absoluteDir = BASE_PATH . '/public/uploads/' . $relativeDir;
        if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0755, true) && !is_dir($absoluteDir)) {
            throw new RuntimeException('Yukleme klasoru olusturulamadi.');
        }

        $resized = self::resizeImage($source, 600);
        $filename = bin2hex(random_bytes(8)) . '_logo.webp';
        $destPath = $absoluteDir . '/' . $filename;

        if (!imagewebp($resized, $destPath, self::WEBP_QUALITY)) {
            imagedestroy($resized);
            imagedestroy($source);

            throw new RuntimeException('Logo kaydedilemedi.');
        }

        imagedestroy($resized);
        imagedestroy($source);

        return $relativeDir . '/' . $filename;
    }

    public static function deleteVehiclePhoto(string $relativeBasePath): void
    {
        foreach (array_keys(self::VARIANTS) as $suffix) {
            $path = BASE_PATH . '/public/uploads/' . $relativeBasePath . '_' . $suffix . '.webp';
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public static function url(?string $relativeBasePath, string $size = 'medium'): ?string
    {
        if ($relativeBasePath === null || $relativeBasePath === '') {
            return null;
        }

        return base_url('/uploads/' . $relativeBasePath . '_' . $size . '.webp');
    }

    /** @param array{tmp_name:string, error:int, size:int} $file */
    private static function assertValidUpload(array $file): void
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Dosya yuklenirken bir hata olustu.');
        }

        if ($file['size'] <= 0 || $file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('Dosya boyutu izin verilen sinirin (8MB) uzerinde.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Gecersiz dosya yukleme istegi.');
        }
    }

    private static function detectMime(string $path): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $path) : false;
        if ($finfo) {
            finfo_close($finfo);
        }

        return $mime !== false ? $mime : '';
    }

    /** @return \GdImage */
    private static function createImageResource(string $path, string $mime)
    {
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            default => false,
        };

        if ($image === false) {
            throw new RuntimeException('Gorsel okunamadi veya bozuk.');
        }

        return $image;
    }

    /** @param \GdImage $source @return \GdImage */
    private static function resizeImage($source, int $maxWidth)
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= $maxWidth) {
            $newWidth = $width;
            $newHeight = $height;
        } else {
            $newWidth = $maxWidth;
            $newHeight = (int) round($height * ($maxWidth / $width));
        }

        $dest = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($dest, false);
        imagesavealpha($dest, true);
        imagecopyresampled($dest, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $dest;
    }
}
