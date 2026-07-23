<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Sozlesme/belge yuklemeleri icin genel amacli guvenli dosya yukleyici.
 *
 * Gorsellerden farkli olarak bu dosyalar public/ disinda (storage/contracts)
 * saklanir; boylece erisim yalnizca uygulama uzerinden (panel veya is_public
 * bayragiyla kontrollu bir indirme rotasi) mumkun olur, dogrudan URL ile
 * tahmin edilerek acilamaz.
 */
final class FileUploadService
{
    private const MAX_BYTES = 15 * 1024 * 1024; // 15 MB

    /** @var array<string, string> mime => uzanti */
    private const ALLOWED_MIME = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    ];

    private const STORAGE_SUBDIR = 'contracts';

    /**
     * @param array{tmp_name:string, error:int, size:int} $file
     * @return string Depolanan dosyanin goreli yolu (storage/contracts altinda)
     */
    public static function storeContractFile(array $file): string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Dosya yüklenirken bir hata oluştu.');
        }

        if ($file['size'] <= 0 || $file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('Dosya boyutu izin verilen sınırın (15MB) üzerinde.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Geçersiz dosya yükleme isteği.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }

        if ($mime === false || !isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Desteklenmeyen dosya türü. Yalnızca PDF, DOC veya DOCX kabul edilir.');
        }

        $dir = BASE_PATH . '/storage/' . self::STORAGE_SUBDIR;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Depolama klasörü oluşturulamadı.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_MIME[$mime];
        $destination = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Dosya kaydedilemedi.');
        }

        return self::STORAGE_SUBDIR . '/' . $filename;
    }

    public static function absolutePath(string $relativePath): string
    {
        return BASE_PATH . '/storage/' . $relativePath;
    }

    public static function delete(string $relativePath): void
    {
        $path = self::absolutePath($relativePath);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * Content-Disposition basligina yazilacak dosya adini guvenli hale getirir
     * (tirnak, satir sonu ve kontrol karakterlerini temizler).
     */
    public static function safeDownloadFilename(string $title, string $extension): string
    {
        $clean = preg_replace('/[^\p{L}\p{N} _-]+/u', '', $title) ?? 'dosya';
        $clean = trim($clean) ?: 'dosya';

        return $clean . '.' . preg_replace('/[^a-z0-9]/i', '', $extension);
    }

    public static function mimeForExtension(string $path): string
    {
        return match (pathinfo($path, PATHINFO_EXTENSION)) {
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            default => 'application/octet-stream',
        };
    }
}
