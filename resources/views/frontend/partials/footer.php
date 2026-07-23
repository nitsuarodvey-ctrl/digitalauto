<?php
$socialLinks = [
    'Instagram' => setting('social_instagram'),
    'Facebook' => setting('social_facebook'),
    'YouTube' => setting('social_youtube'),
    'TikTok' => setting('social_tiktok'),
];
$footerPages = [
    ['label' => 'Kiralama Koşulları', 'path' => '/kiralama-kosullari'],
    ['label' => 'Nasıl Çalışır?', 'path' => '/nasil-calisir'],
    ['label' => 'Hakkımızda', 'path' => '/hakkimizda'],
    ['label' => 'Sık Sorulan Sorular', 'path' => '/sss'],
    ['label' => 'KVKK Aydınlatma Metni', 'path' => '/kvkk-aydinlatma-metni'],
    ['label' => 'Gizlilik Politikası', 'path' => '/gizlilik-politikasi'],
    ['label' => 'Çerez Politikası', 'path' => '/cerez-politikasi'],
];
?>
<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-col">
            <h3><?= e(setting('business_name', 'DigitalAuto')) ?></h3>
            <p><?= nl2br(e((string) setting('address', ''))) ?></p>
            <?php if (setting('phone')): ?><p>📞 <a href="tel:<?= e(preg_replace('/\s+/', '', (string) setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p><?php endif; ?>
        </div>

        <div class="site-footer-col">
            <h3>Kurumsal</h3>
            <ul>
                <?php foreach ($footerPages as $link): ?>
                    <li><a href="<?= e(base_url($link['path'])) ?>"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="site-footer-col">
            <h3>Bizi Takip Edin</h3>
            <ul class="site-footer-social">
                <?php foreach ($socialLinks as $label => $url): ?>
                    <?php if (!empty($url)): ?>
                        <li><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="site-footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= e(setting('business_name', 'DigitalAuto')) ?>. Tüm hakları saklıdır.</p>
    </div>
</footer>
