<?php

declare(strict_types=1);

/**
 * Ilk kurulum seed betigi.
 * Kullanim:
 *   php database/seeds/001_seed_admin_and_settings.php
 *   php database/seeds/001_seed_admin_and_settings.php admin@umutrentacar.com "GucluBirSifre123!"
 *
 * Sifre parametresi verilmezse guvenli rastgele bir sifre uretilir ve
 * yalnizca bir kez ekrana yazdirilir. Bu sifreyi guvenli bir yerde saklayip
 * ilk girişten sonra degistirin.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu betik yalnizca komut satirindan calistirilabilir.');
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/Core/Database.php';
require_once __DIR__ . '/../../app/Models/Admin.php';
require_once __DIR__ . '/../../app/Models/Setting.php';

use App\Core\Database;
use App\Models\Admin;
use App\Models\Setting;

$pdo = Database::connection();

// ---- Isletme ayarlari (UMUT RENT A CAR ile seed edilir) ----
$settings = [
    ['business_name', 'UMUT RENT A CAR', 'string', 'business'],
    ['business_mode', 'rental', 'string', 'business'],
    ['phone', '0541 971 30 67', 'string', 'business'],
    ['whatsapp_number', '905419713067', 'string', 'business'],
    ['address', 'Piri Reis Mahallesi, 324. Sokak No:52, 35280 Konak / İzmir', 'text', 'business'],
    ['city', 'İzmir', 'string', 'business'],
    ['country', 'Türkiye', 'string', 'business'],
    ['timezone', 'Europe/Istanbul', 'string', 'business'],
    ['currency', 'TRY', 'string', 'business'],
    ['language', 'tr', 'string', 'business'],
    ['service_area_description', 'İzmir merkezli olmakla birlikte şehir içi, havalimanı, otogar, adres ve uygun durumlarda şehir dışı araç teslimatı yapılabilmektedir.', 'text', 'business'],
    ['logo_path', '', 'string', 'branding'],
    ['color_primary', '#1b1f27', 'string', 'branding'],
    ['color_secondary', '#2c3340', 'string', 'branding'],
    ['color_accent', '#ff6a00', 'string', 'branding'],
    ['social_instagram', '', 'string', 'social'],
    ['social_facebook', '', 'string', 'social'],
    ['social_youtube', '', 'string', 'social'],
    ['social_tiktok', '', 'string', 'social'],
    ['lead_number_prefix', 'UR-', 'string', 'system'],
];

foreach ($settings as [$key, $value, $type, $group]) {
    Setting::upsert($key, $value, $type, $group);
    echo "  [ayar]  {$key}\n";
}

echo "\nIsletme ayarlari seed edildi.\n\n";

// ---- Ilk yonetici hesabi ----
$email = $argv[1] ?? 'admin@umutrentacar.com';
$plainPassword = $argv[2] ?? null;

$stmt = $pdo->prepare('SELECT id FROM admins WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);

if ($stmt->fetch() !== false) {
    echo "Bu e-posta ile bir yonetici zaten mevcut, admin olusturma atlandi: {$email}\n";
    exit(0);
}

$generatedPassword = false;
if ($plainPassword === null) {
    $plainPassword = bin2hex(random_bytes(6));
    $generatedPassword = true;
}

$passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
Admin::create('Yönetici', $email, $passwordHash, 'owner');

echo "Yonetici hesabi olusturuldu:\n";
echo "  E-posta : {$email}\n";
if ($generatedPassword) {
    echo "  Sifre   : {$plainPassword}  (bu sifre yalnizca simdi gosteriliyor, ilk girişten sonra degistirin)\n";
} else {
    echo "  Sifre   : (belirttiginiz sifre kullanildi)\n";
}
