<?php
$mapQuery = rawurlencode(setting('address', '') . ', ' . setting('city', 'İzmir'));
$phone = (string) setting('phone', '');
$phoneDigits = preg_replace('/\s+/', '', $phone) ?? $phone;
?>
<div class="container">
    <div class="section-heading">
        <h1>İletişim</h1>
        <p>Sorularınız için bize ulaşın, en kısa sürede dönüş yapalım.</p>
    </div>

    <div class="contact-grid">
        <div>
            <h2>İletişim Bilgileri</h2>
            <p><strong>Adres:</strong><br><?= nl2br(e((string) setting('address', ''))) ?></p>
            <?php if ($phone !== ''): ?><p><strong>Telefon:</strong> <a href="tel:<?= e($phoneDigits) ?>"><?= e($phone) ?></a></p><?php endif; ?>
            <?php if (setting('whatsapp_number')): ?>
                <p>
                    <a class="btn btn-whatsapp" target="_blank" rel="noopener"
                       href="https://wa.me/<?= e(setting('whatsapp_number')) ?>?text=<?= rawurlencode('Merhaba, araç kiralama hakkında bilgi almak istiyorum.') ?>">
                        WhatsApp Üzerinden Yazın
                    </a>
                </p>
            <?php endif; ?>
            <p><?= e(setting('service_area_description', '')) ?></p>

            <div class="contact-map" style="margin-top:20px;">
                <iframe src="https://www.google.com/maps?q=<?= $mapQuery ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Konum"></iframe>
            </div>
        </div>

        <div class="sidebar-card">
            <h2 style="margin-top:0;">Kiralama Talebi Oluşturun</h2>
            <?php require BASE_PATH . '/resources/views/frontend/partials/lead-form.php'; ?>
        </div>
    </div>
</div>
