<?php
use App\Helpers\Csrf;
/** @var array<int, array<string, mixed>> $faqs */
?>
<section class="admin-panel">
    <h2>Yeni Soru Ekle</h2>
    <form method="post" action="<?= e(base_url('/admin/sss')) ?>" class="form-grid">
        <?= Csrf::field() ?>
        <div class="form-field form-field-full">
            <label for="question">Soru *</label>
            <input type="text" id="question" name="question" required maxlength="300">
        </div>
        <div class="form-field form-field-full">
            <label for="answer">Cevap *</label>
            <textarea id="answer" name="answer" rows="3" required></textarea>
        </div>
        <div class="form-field">
            <label for="sort_order">Sıralama</label>
            <input type="number" id="sort_order" name="sort_order" value="0">
        </div>
        <div class="form-field form-field-checkbox">
            <label><input type="checkbox" name="is_active" checked> Aktif</label>
        </div>
        <div class="form-field">
            <button type="submit" class="btn btn-primary">Ekle</button>
        </div>
    </form>
</section>

<section class="admin-panel">
    <h2>Sorular</h2>
    <?php if (empty($faqs)): ?>
        <p class="admin-empty">Henüz soru eklenmedi.</p>
    <?php else: ?>
        <?php foreach ($faqs as $faq): ?>
            <details class="faq-admin-item">
                <summary><?= e($faq['question']) ?> <?= $faq['is_active'] ? '' : '(pasif)' ?></summary>
                <form method="post" action="<?= e(base_url('/admin/sss/' . $faq['id'] . '/guncelle')) ?>" class="form-grid">
                    <?= Csrf::field() ?>
                    <div class="form-field form-field-full">
                        <label>Soru</label>
                        <input type="text" name="question" value="<?= e($faq['question']) ?>" required maxlength="300">
                    </div>
                    <div class="form-field form-field-full">
                        <label>Cevap</label>
                        <textarea name="answer" rows="3" required><?= e($faq['answer']) ?></textarea>
                    </div>
                    <div class="form-field">
                        <label>Sıralama</label>
                        <input type="number" name="sort_order" value="<?= (int) $faq['sort_order'] ?>">
                    </div>
                    <div class="form-field form-field-checkbox">
                        <label><input type="checkbox" name="is_active" <?= $faq['is_active'] ? 'checked' : '' ?>> Aktif</label>
                    </div>
                    <div class="form-field admin-table-actions">
                        <button type="submit" class="btn btn-primary btn-small">Kaydet</button>
                    </div>
                </form>
                <form method="post" action="<?= e(base_url('/admin/sss/' . $faq['id'] . '/sil')) ?>" onsubmit="return confirm('Bu soruyu silmek istediğinize emin misiniz?');">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-danger btn-small">Sil</button>
                </form>
            </details>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
