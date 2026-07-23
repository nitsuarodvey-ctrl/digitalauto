<?php

declare(strict_types=1);

/**
 * Yonetim paneli rotalari.
 *
 * @var \App\Core\Router $router
 */

use App\Controllers\Admin\ActivityLogController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\ContractController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\FaqController;
use App\Controllers\Admin\LeadController;
use App\Controllers\Admin\PageController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\UserController;
use App\Controllers\Admin\VehicleBrandController;
use App\Controllers\Admin\VehicleCategoryController;
use App\Controllers\Admin\VehicleController;
use App\Controllers\Admin\VehicleFeatureController;
use App\Controllers\Admin\VehicleImageController;
use App\Middleware\AuthMiddleware;
use App\Middleware\OwnerMiddleware;

$router->get('/admin', function (): void {
    $target = empty($_SESSION['admin_id']) ? '/admin/giris' : '/admin/panel';
    header('Location: ' . base_url($target));
});

$router->get('/admin/giris', [AuthController::class, 'showLogin']);
$router->post('/admin/giris', [AuthController::class, 'login']);
$router->post('/admin/cikis', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/admin/panel', [DashboardController::class, 'index'], [AuthMiddleware::class]);

// ---- Araç kategorileri ----
$router->get('/admin/arac-kategorileri', [VehicleCategoryController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/arac-kategorileri', [VehicleCategoryController::class, 'store'], [AuthMiddleware::class]);
$router->post('/admin/arac-kategorileri/{id}/guncelle', [VehicleCategoryController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/arac-kategorileri/{id}/sil', [VehicleCategoryController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Araç markaları ----
$router->get('/admin/arac-markalari', [VehicleBrandController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/arac-markalari', [VehicleBrandController::class, 'store'], [AuthMiddleware::class]);
$router->post('/admin/arac-markalari/{id}/guncelle', [VehicleBrandController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/arac-markalari/{id}/sil', [VehicleBrandController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Talepler ----
$router->get('/admin/talepler', [LeadController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/talepler/{id}', [LeadController::class, 'show'], [AuthMiddleware::class]);
$router->post('/admin/talepler/{id}/durum', [LeadController::class, 'updateStatus'], [AuthMiddleware::class]);
$router->post('/admin/talepler/{id}/not', [LeadController::class, 'updateNotes'], [AuthMiddleware::class]);
$router->post('/admin/talepler/{id}/anonimlestir', [LeadController::class, 'anonymize'], [AuthMiddleware::class]);
$router->post('/admin/talepler/{id}/sil', [LeadController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Araç özellikleri ----
$router->get('/admin/arac-ozellikleri', [VehicleFeatureController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/arac-ozellikleri', [VehicleFeatureController::class, 'store'], [AuthMiddleware::class]);
$router->post('/admin/arac-ozellikleri/{id}/guncelle', [VehicleFeatureController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/arac-ozellikleri/{id}/sil', [VehicleFeatureController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Araçlar ----
$router->get('/admin/araclar', [VehicleController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/araclar/yeni', [VehicleController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/araclar', [VehicleController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/araclar/{id}/duzenle', [VehicleController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/guncelle', [VehicleController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/sil', [VehicleController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Araç medyası (AJAX) ----
$router->post('/admin/araclar/{id}/gorseller', [VehicleImageController::class, 'upload'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/video', [VehicleImageController::class, 'addVideo'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/gorseller/sirala', [VehicleImageController::class, 'reorder'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/gorseller/{imageId}/kapak', [VehicleImageController::class, 'setCover'], [AuthMiddleware::class]);
$router->post('/admin/araclar/{id}/gorseller/{imageId}/sil', [VehicleImageController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Sözleşmeler ----
$router->get('/admin/sozlesmeler', [ContractController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/sozlesmeler', [ContractController::class, 'store'], [AuthMiddleware::class]);
$router->post('/admin/sozlesmeler/{id}/guncelle', [ContractController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/sozlesmeler/{id}/sil', [ContractController::class, 'destroy'], [AuthMiddleware::class]);
$router->get('/admin/sozlesmeler/{id}/indir', [ContractController::class, 'download'], [AuthMiddleware::class]);

// ---- Sayfalar ----
$router->get('/admin/sayfalar', [PageController::class, 'index'], [AuthMiddleware::class]);
$router->get('/admin/sayfalar/yeni', [PageController::class, 'create'], [AuthMiddleware::class]);
$router->post('/admin/sayfalar', [PageController::class, 'store'], [AuthMiddleware::class]);
$router->get('/admin/sayfalar/{id}/duzenle', [PageController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/admin/sayfalar/{id}/guncelle', [PageController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/sayfalar/{id}/sil', [PageController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Sık Sorulan Sorular ----
$router->get('/admin/sss', [FaqController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/sss', [FaqController::class, 'store'], [AuthMiddleware::class]);
$router->post('/admin/sss/{id}/guncelle', [FaqController::class, 'update'], [AuthMiddleware::class]);
$router->post('/admin/sss/{id}/sil', [FaqController::class, 'destroy'], [AuthMiddleware::class]);

// ---- Ayarlar ----
$router->get('/admin/ayarlar', [SettingsController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/ayarlar', [SettingsController::class, 'update'], [AuthMiddleware::class]);

// ---- Kullanıcılar (yalnizca 'owner' rolu) ----
$router->get('/admin/kullanicilar', [UserController::class, 'index'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/admin/kullanicilar', [UserController::class, 'store'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/admin/kullanicilar/{id}/guncelle', [UserController::class, 'update'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/admin/kullanicilar/{id}/sil', [UserController::class, 'destroy'], [AuthMiddleware::class, OwnerMiddleware::class]);

// ---- İşlem Kayıtları ----
$router->get('/admin/islem-kayitlari', [ActivityLogController::class, 'index'], [AuthMiddleware::class]);
