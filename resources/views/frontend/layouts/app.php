<?php
use App\Services\ImageUploadService;
use App\Services\SeoService;

/**
 * @var string $pageTitle
 * @var string|null $metaDescription
 * @var string|null $canonicalPath
 * @var string $content
 * @var array<int, array{label:string, url:?string}>|null $breadcrumbs
 * @var array<int, array<string, mixed>>|null $jsonLd Sayfaya ozel ek schema.org varliklari (Vehicle, FAQPage...)
 */
$metaDescription ??= (string) setting('service_area_description', '');
$canonicalPath ??= $_SERVER['REQUEST_URI'] ?? '/';

$schemaEntities = $jsonLd ?? [];
if (!empty($breadcrumbs)) {
    $schemaEntities[] = SeoService::breadcrumbSchema($breadcrumbs);
}
$logoPath = setting('logo_path');
$whatsappNumber = (string) setting('whatsapp_number', '');
$phone = (string) setting('phone', '');
$phoneDigits = preg_replace('/\s+/', '', $phone) ?? $phone;
$whatsappDefaultMessage = rawurlencode('Merhaba, araç kiralama hakkında bilgi almak istiyorum.');

$navLinks = [
    ['label' => 'Ana Sayfa', 'path' => '/'],
    ['label' => 'Araçlarımız', 'path' => '/araclarimiz'],
    ['label' => 'Nasıl Çalışır?', 'path' => '/nasil-calisir'],
    ['label' => 'Hakkımızda', 'path' => '/hakkimizda'],
    ['label' => 'SSS', 'path' => '/sss'],
    ['label' => 'İletişim', 'path' => '/iletisim'],
];
?><!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e(setting('business_name', 'DigitalAuto')) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="robots" content="<?= e($robots ?? 'index, follow') ?>">
    <link rel="canonical" href="<?= e(base_url($canonicalPath)) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?> · <?= e(setting('business_name', 'DigitalAuto')) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:url" content="<?= e(base_url($canonicalPath)) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="<?= e(asset('images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="manifest" href="<?= e(base_url('/manifest.webmanifest')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/frontend.css')) ?>">
    <?= $extraHead ?? '' ?>
    <script type="application/ld+json"><?= SeoService::renderJsonLd($schemaEntities) ?></script>
</head>
<body>
    <a class="skip-link" href="#main-content">İçeriğe geç</a>

    <header class="site-header">
        <div class="site-header-inner">
            <a class="site-logo" href="<?= e(base_url('/')) ?>">
                <?php if ($logoPath): ?>
                    <img src="<?= e(ImageUploadService::url($logoPath, 'medium')) ?>" alt="<?= e(setting('business_name', 'DigitalAuto')) ?>">
                <?php else: ?>
                    <span class="logo-mark" aria-hidden="true">U</span>
                    <span class="logo-word"><?= e(setting('business_name', 'DigitalAuto')) ?></span>
                <?php endif; ?>
            </a>

            <button class="site-nav-toggle" id="siteNavToggle" type="button" aria-label="Menüyü aç/kapat" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="site-nav" id="siteNav">
                <?php foreach ($navLinks as $link): ?>
                    <a href="<?= e(base_url($link['path'])) ?>" class="<?= $canonicalPath === $link['path'] ? 'is-active' : '' ?>"><?= e($link['label']) ?></a>
                <?php endforeach; ?>
                <div class="site-nav-cta">
                    <?php if ($phone !== ''): ?><a class="btn btn-outline" href="tel:<?= e($phoneDigits) ?>">Bizi Ara</a><?php endif; ?>
                    <?php if ($whatsappNumber !== ''): ?>
                        <a class="btn btn-whatsapp" target="_blank" rel="noopener" href="https://wa.me/<?= e($whatsappNumber) ?>?text=<?= $whatsappDefaultMessage ?>">WhatsApp <span aria-hidden="true">↗</span></a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <?php if (!empty($breadcrumbs)): ?>
        <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <?php endif; ?>

    <main id="main-content">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

    <div class="sticky-cta-bar">
        <?php if ($phone !== ''): ?><a class="sticky-cta-btn" href="tel:<?= e($phoneDigits) ?>">📞 Ara</a><?php endif; ?>
        <?php if ($whatsappNumber !== ''): ?>
            <a class="sticky-cta-btn sticky-cta-whatsapp" target="_blank" rel="noopener" href="https://wa.me/<?= e($whatsappNumber) ?>?text=<?= $whatsappDefaultMessage ?>">WhatsApp</a>
        <?php endif; ?>
    </div>

    <script src="<?= e(asset('js/frontend.js')) ?>" defer></script>
    <script src="<?= e(asset('js/lead-form.js')) ?>" defer></script>
</body>
</html>
