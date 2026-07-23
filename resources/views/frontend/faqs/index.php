<?php
/** @var array<int, array<string, mixed>> $faqs */
?>
<div class="container">
    <div class="section-heading">
        <h1>Sık Sorulan Sorular</h1>
    </div>

    <div style="max-width:760px;margin:0 auto;">
        <?php if (empty($faqs)): ?>
            <p class="empty-state">Şu anda yayınlanmış bir soru bulunmuyor.</p>
        <?php else: ?>
            <?php foreach ($faqs as $faq): ?>
                <details class="faq-item" data-faq-item>
                    <summary><?= e($faq['question']) ?></summary>
                    <p><?= e($faq['answer']) ?></p>
                </details>
            <?php endforeach; ?>
        <?php endif; ?>

        <p style="text-align:center;margin-top:24px;">
            Aradığınız cevabı bulamadınız mı?
            <a href="<?= e(base_url('/iletisim')) ?>">Bizimle iletişime geçin.</a>
        </p>
    </div>
</div>
