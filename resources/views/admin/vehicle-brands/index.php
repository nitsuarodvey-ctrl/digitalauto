<?php
use App\Helpers\Csrf;
/** @var array<int, array<string, mixed>> $brands */
?>
<div class="admin-tabs">
    <a class="admin-tab" href="<?= e(base_url('/admin/arac-kategorileri')) ?>">Kategoriler</a>
    <a class="admin-tab is-active" href="<?= e(base_url('/admin/arac-markalari')) ?>">Markalar</a>
    <a class="admin-tab" href="<?= e(base_url('/admin/arac-ozellikleri')) ?>">Özellikler</a>
</div>

<section class="admin-panel">
    <h2>Yeni Marka Ekle</h2>
    <form method="post" action="<?= e(base_url('/admin/arac-markalari')) ?>" class="form-grid form-grid-compact">
        <?= Csrf::field() ?>
        <div class="form-field">
            <label for="name">Marka Adı</label>
            <input type="text" id="name" name="name" required maxlength="80">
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
    <h2>Markalar</h2>
    <?php if (empty($brands)): ?>
        <p class="admin-empty">Henüz marka eklenmedi.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ad</th>
                    <th>Slug</th>
                    <th>Sıra</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($brands as $brand): ?>
                    <tr>
                        <td><?= e($brand['name']) ?></td>
                        <td><?= e($brand['slug']) ?></td>
                        <td><?= (int) $brand['sort_order'] ?></td>
                        <td><?= $brand['is_active'] ? 'Aktif' : 'Pasif' ?></td>
                        <td class="admin-table-actions">
                            <details>
                                <summary class="btn btn-small">Düzenle</summary>
                                <form method="post" action="<?= e(base_url('/admin/arac-markalari/' . $brand['id'] . '/guncelle')) ?>" class="form-grid form-grid-compact">
                                    <?= Csrf::field() ?>
                                    <div class="form-field">
                                        <label>Ad</label>
                                        <input type="text" name="name" value="<?= e($brand['name']) ?>" required maxlength="80">
                                    </div>
                                    <div class="form-field">
                                        <label>Sıra</label>
                                        <input type="number" name="sort_order" value="<?= (int) $brand['sort_order'] ?>">
                                    </div>
                                    <div class="form-field form-field-checkbox">
                                        <label><input type="checkbox" name="is_active" <?= $brand['is_active'] ? 'checked' : '' ?>> Aktif</label>
                                    </div>
                                    <div class="form-field">
                                        <button type="submit" class="btn btn-primary btn-small">Kaydet</button>
                                    </div>
                                </form>
                            </details>
                            <form method="post" action="<?= e(base_url('/admin/arac-markalari/' . $brand['id'] . '/sil')) ?>" onsubmit="return confirm('Bu markayı silmek istediğinize emin misiniz?');">
                                <?= Csrf::field() ?>
                                <button type="submit" class="btn btn-danger btn-small">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
