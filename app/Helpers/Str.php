<?php

declare(strict_types=1);

namespace App\Helpers;

final class Str
{
    private const TR_MAP = [
        'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's',
        'ğ' => 'g', 'Ğ' => 'g', 'ü' => 'u', 'Ü' => 'u',
        'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c',
    ];

    public static function slug(string $text): string
    {
        $text = strtr($text, self::TR_MAP);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';

        return trim($text, '-');
    }

    public static function randomToken(int $bytes = 16): string
    {
        return bin2hex(random_bytes($bytes));
    }

    /**
     * Turkiye numaralarini wa.me baglantilari icin gereken 90XXXXXXXXXX formatina cevirir.
     */
    public static function normalizeTurkishPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '90' . substr($digits, 1);
        }

        if (str_starts_with($digits, '90')) {
            return $digits;
        }

        return '90' . $digits;
    }
}
