<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sayfa Bulunamadı · <?= e((string) setting('business_name', 'DigitalAuto')) ?></title>
    <meta name="robots" content="noindex, follow">
    <link rel="stylesheet" href="<?= e(asset('css/frontend.css')) ?>">
</head>
<body>
    <main class="placeholder-page">
        <div class="placeholder-card">
            <h1>404</h1>
            <p>Aradığınız sayfa bulunamadı. Ana sayfaya dönerek aracınızı seçebilir veya bizimle iletişime geçebilirsiniz.</p>
            <div class="placeholder-actions" style="display:flex;flex-direction:column;gap:10px;margin-top:20px;">
                <a class="btn btn-primary" href="<?= e(base_url('/')) ?>">Ana Sayfaya Dön</a>
                <a class="btn btn-outline" href="<?= e(base_url('/araclarimiz')) ?>">Araçlarımızı İnceleyin</a>
            </div>
        </div>
    </main>
</body>
</html>
