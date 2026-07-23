<?php
use App\Helpers\Csrf;
/** @var array<string, mixed>|null $page */
$isEdit = $page !== null;
$action = $isEdit ? base_url('/admin/sayfalar/' . $page['id'] . '/guncelle') : base_url('/admin/sayfalar');
$v = static fn (string $key, mixed $default = '') => e((string) ($page[$key] ?? $default));
?>
<form method="post" action="<?= e($action) ?>">
    <?= Csrf::field() ?>
    <div class="form-grid">
        <div class="form-field">
            <label for="title">Sayfa Başlığı *</label>
            <input type="text" id="title" name="title" required maxlength="180" value="<?= $v('title') ?>">
        </div>
        <div class="form-field">
            <label for="slug">URL Slug</label>
            <input type="text" id="slug" name="slug" maxlength="180" value="<?= $v('slug') ?>" placeholder="Boş bırakılırsa başlıktan otomatik oluşturulur">
        </div>
        <div class="form-field">
            <label for="sort_order">Sıralama</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= $v('sort_order', 0) ?>">
        </div>
        <div class="form-field form-field-checkbox">
            <label><input type="checkbox" name="is_published" <?= ($page['is_published'] ?? true) ? 'checked' : '' ?>> Yayında</label>
        </div>
        <div class="form-field form-field-full">
            <label for="content">İçerik (HTML desteklenir)</label>
            <textarea id="content" name="content" rows="14"><?= $v('content') ?></textarea>
            <p class="form-hint">Bu içerik yalnızca panele giriş yapmış yöneticiler tarafından düzenlenebildiği için temel HTML etiketleri (p, h2, ul, a, strong vb.) kullanılabilir.</p>
        </div>
        <div class="form-field form-field-full">
            <label for="seo_title">SEO Başlığı</label>
            <input type="text" id="seo_title" name="seo_title" maxlength="160" value="<?= $v('seo_title') ?>">
        </div>
        <div class="form-field form-field-full">
            <label for="seo_description">SEO Açıklaması</label>
            <textarea id="seo_description" name="seo_description" maxlength="300" rows="2"><?= $v('seo_description') ?></textarea>
        </div>
    </div>
    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">Kaydet</button>
        <a class="btn" href="<?= e(base_url('/admin/sayfalar')) ?>">Listeye Dön</a>
    </div>
</form>
