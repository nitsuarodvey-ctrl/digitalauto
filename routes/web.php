<?php

declare(strict_types=1);

/**
 * Genel (frontend) rotalar. Bu dosya public/index.php icinden $router
 * degiskeni tanimliyken require edilir.
 *
 * @var \App\Core\Router $router
 */

use App\Controllers\ContactController;
use App\Controllers\ContractController;
use App\Controllers\FaqPageController;
use App\Controllers\HomeController;
use App\Controllers\LeadController;
use App\Controllers\PageController;
use App\Controllers\SeoFilesController;
use App\Controllers\VehicleController;

$router->get('/', [HomeController::class, 'index']);
$router->post('/talep-olustur', [LeadController::class, 'store']);
$router->get('/sozlesmeler/{id}/indir', [ContractController::class, 'download']);

$router->get('/araclarimiz', [VehicleController::class, 'index']);
$router->get('/araclarimiz/{slug}', [VehicleController::class, 'show']);

$router->get('/sss', [FaqPageController::class, 'index']);
$router->get('/iletisim', [ContactController::class, 'index']);

$router->get('/sitemap.xml', [SeoFilesController::class, 'sitemap']);
$router->get('/robots.txt', [SeoFilesController::class, 'robots']);
$router->get('/manifest.webmanifest', [SeoFilesController::class, 'manifest']);

// Statik icerik sayfalari (Hakkimizda, Kiralama Kosullari, KVKK, vb.)
// `pages` tablosundan slug ile okunur. Daha spesifik rotalardan SONRA
// tanimlandigi icin yukaridaki rotalarla catismaz.
$router->get('/{slug}', [PageController::class, 'show']);
