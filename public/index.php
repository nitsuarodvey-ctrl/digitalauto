<?php

declare(strict_types=1);

/**
 * DigitalAuto - Tek giris noktasi (front controller).
 * Tum istekler .htaccess / nginx yapilandirmasi araciligiyla buraya yonlendirilir.
 */

// PHP'nin gelistirme sunucusunda bu dosya router olarak kullanilir. Statik
// varliklari (CSS, JavaScript, gorseller) uygulama rotalarina dusurmeden
// dogrudan sunucuya birak; Apache/Nginx bu islemi zaten kendisi yapar.
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $staticFile = __DIR__ . $requestPath;

    if ($requestPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

$appConfig = require_once __DIR__ . '/../config/config.php';

// ---- Basit PSR-4 benzeri autoloader (Composer kullanilmiyor) ----
spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }

    $relative = substr($class, strlen('App\\'));
    $path = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require $path;
    }
});

require_once __DIR__ . '/../app/Helpers/functions.php';

// ---- Guvenli oturum yapilandirmasi ----
$sessionPath = BASE_PATH . '/storage/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}

// Istemcinin kendi belirledigi (uninitialized) bir session ID'nin kabul
// edilmesini engeller; session fixation saldirilarina karsi ek katman.
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => $appConfig['session']['lifetime'],
    'path' => '/',
    'domain' => '',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_name($appConfig['session']['name']);
session_start();

// ---- Hatalari yakala, production'da kullaniciya SQL/sistem detayi gosterme ----
set_exception_handler(static function (Throwable $e): void {
    error_log('[UNCAUGHT] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());

    http_response_code(500);

    if (APP_DEBUG) {
        echo '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo 'Beklenmeyen bir hata olustu. Lutfen daha sonra tekrar deneyin.';
    }
});

use App\Core\Request;
use App\Core\Router;

$router = new Router();

// Not: admin.php ONCE yuklenir. web.php sonunda tanimli genel `/{slug}`
// yakalayici rota, sonradan eklenen hicbir rotayi ele geciremeyecegi icin
// (Router ilk eslesen rotayi kullanir) admin rotalari once tanimlanmalidir.
require BASE_PATH . '/routes/admin.php';
require BASE_PATH . '/routes/web.php';

$router->dispatch(new Request());
