<?php
/**
 * @var string $pageTitle
 * @var string $content
 * @var string|null $activeMenu
 */
use App\Helpers\Flash;

$activeMenu ??= '';

$menu = [
    ['key' => 'dashboard', 'label' => 'Kontrol Paneli', 'path' => '/admin/panel'],
    ['key' => 'vehicles', 'label' => 'Araçlar', 'path' => '/admin/araclar'],
    ['key' => 'vehicle_categories', 'label' => 'Araç Kategorileri', 'path' => '/admin/arac-kategorileri'],
    ['key' => 'leads', 'label' => 'Talepler', 'path' => '/admin/talepler'],
    ['key' => 'contracts', 'label' => 'Sözleşmeler', 'path' => '/admin/sozlesmeler'],
    ['key' => 'pages', 'label' => 'Sayfalar', 'path' => '/admin/sayfalar'],
    ['key' => 'faqs', 'label' => 'Sık Sorulan Sorular', 'path' => '/admin/sss'],
    ['key' => 'media', 'label' => 'Medya', 'path' => null],
    ['key' => 'settings', 'label' => 'Ayarlar', 'path' => '/admin/ayarlar'],
    ['key' => 'users', 'label' => 'Kullanıcılar', 'path' => ($_SESSION['admin_role'] ?? null) === 'owner' ? '/admin/kullanicilar' : null],
    ['key' => 'activity_logs', 'label' => 'İşlem Kayıtları', 'path' => '/admin/islem-kayitlari'],
];
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Yönetim Paneli') ?> · <?= e(setting('business_name', 'DigitalAuto')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin">
<div class="admin-shell">
    <button class="admin-nav-toggle" id="navToggle" type="button" aria-label="Menüyü aç/kapat">☰</button>

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand"><?= e(setting('business_name', 'DigitalAuto')) ?></div>
        <nav class="admin-menu">
            <?php foreach ($menu as $item): ?>
                <?php if ($item['path']): ?>
                    <a href="<?= e(base_url($item['path'])) ?>" class="admin-menu-link <?= $activeMenu === $item['key'] ? 'is-active' : '' ?>">
                        <?= e($item['label']) ?>
                    </a>
                <?php else: ?>
                    <span class="admin-menu-link is-disabled" title="Sonraki fazda eklenecek"><?= e($item['label']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
            <form action="<?= e(base_url('/admin/cikis')) ?>" method="post" class="admin-menu-logout-form">
                <?= \App\Helpers\Csrf::field() ?>
                <button type="submit" class="admin-menu-link admin-menu-logout">Çıkış</button>
            </form>
        </nav>
    </aside>

    <main class="admin-content">
        <header class="admin-topbar">
            <h1><?= e($pageTitle ?? '') ?></h1>
            <?php if (!empty($_SESSION['admin_name'])): ?>
                <span class="admin-user"><?= e($_SESSION['admin_name']) ?></span>
            <?php endif; ?>
        </header>

        <div class="admin-flashes">
            <?php foreach (Flash::pull() as $flash): ?>
                <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>
        </div>

        <div class="admin-page">
            <?= $content ?>
        </div>
    </main>
</div>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
