<?php

declare(strict_types=1);

/**
 * Baslangic arac kategorilerini seed eder (spec'te tanimli sabit liste).
 * Kullanim: php database/seeds/002_seed_vehicle_categories.php
 *
 * Not: Bu yalnizca KATEGORI tanimlarini ekler, sahte/ornek arac eklemez.
 * Araclar daima gercek filo bilgileriyle panelden girilmelidir.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu betik yalnizca komut satirindan calistirilabilir.');
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../app/Core/Database.php';
require_once __DIR__ . '/../../app/Helpers/Str.php';
require_once __DIR__ . '/../../app/Models/VehicleCategory.php';

use App\Models\VehicleCategory;
use App\Helpers\Str;

$categories = [
    'Ekonomik',
    'Orta Sınıf',
    'Üst Sınıf',
    'SUV',
    'Ticari',
    'Minibüs / VIP',
    'Otomatik',
    'Manuel',
];

foreach ($categories as $index => $name) {
    $slug = Str::slug($name);

    if (VehicleCategory::findBySlug($slug) !== null) {
        echo "  [atlandi]  {$name}\n";
        continue;
    }

    VehicleCategory::create($name, $slug, $index * 10, true);
    echo "  [eklendi]  {$name}\n";
}

echo "\nKategori seed islemi tamamlandi.\n";
