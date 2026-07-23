<?php
use App\Helpers\Csrf;
/**
 * @var string|null $error
 */
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Girişi · <?= e(setting('business_name', 'DigitalAuto')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin admin-auth-body">
    <main class="login-card">
        <h1 class="login-title"><?= e(setting('business_name', 'DigitalAuto')) ?></h1>
        <p class="login-subtitle">Yönetim Paneli Girişi</p>

        <?php if (!empty($error)): ?>
            <div class="flash flash-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(base_url('/admin/giris')) ?>" class="login-form">
            <?= Csrf::field() ?>

            <label for="email">E-posta</label>
            <input type="email" id="email" name="email" required autofocus autocomplete="username">

            <label for="password">Şifre</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <button type="submit" class="btn btn-primary btn-block">Giriş Yap</button>
        </form>
    </main>
</body>
</html>
