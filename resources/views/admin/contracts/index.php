<?php
use App\Helpers\Csrf;
/**
 * @var array<int, array<string, mixed>> $contracts
 * @var array<string, string> $types
 */
?>
<section class="admin-panel">
    <h2>Yeni Sözleşme / Belge Ekle</h2>
    <form method="post" action="<?= e(base_url('/admin/sozlesmeler')) ?>" enctype="multipart/form-data" class="form-grid">
        <?= Csrf::field() ?>
        <div class="form-field">
            <label for="title">Başlık *</label>
            <input type="text" id="title" name="title" required maxlength="180">
        </div>
        <div class="form-field">
            <label for="type">Sözleşme Türü</label>
            <select id="type" name="type">
                <?php foreach ($types as $key => $label): ?>
                    <option value="<?= e($key) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="version">Versiyon</label>
            <input type="text" id="version" name="version" value="1.0" maxlength="20">
        </div>
        <div class="form-field">
            <label for="file">Dosya (PDF/DOC/DOCX, maks. 15MB)</label>
            <input type="file" id="file" name="file" accept=".pdf,.doc,.docx">
        </div>
        <div class="form-field form-field-checkbox">
            <label><input type="checkbox" name="is_active" checked> Aktif</label>
        </div>
        <div class="form-field form-field-checkbox">
            <label><input type="checkbox" name="is_public"> Halka açık (yayınla)</label>
        </div>
        <div class="form-field form-field-full">
            <label for="description">Açıklama</label>
            <textarea id="description" name="description" rows="2"></textarea>
        </div>
        <div class="form-field form-field-full">
            <label for="admin_note">Yönetici Notu</label>
            <textarea id="admin_note" name="admin_note" rows="2"></textarea>
        </div>
        <div class="form-field">
            <button type="submit" class="btn btn-primary">Ekle</button>
        </div>
    </form>
</section>

<section class="admin-panel">
    <h2>Sözleşmeler</h2>
    <?php if (empty($contracts)): ?>
        <p class="admin-empty">Henüz sözleşme eklenmedi.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Başlık</th>
                    <th>Tür</th>
                    <th>Versiyon</th>
                    <th>Dosya</th>
                    <th>Durum</th>
                    <th>Güncellenme</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contracts as $contract): ?>
                    <tr>
                        <td><?= e($contract['title']) ?></td>
                        <td><?= e($types[$contract['type']] ?? $contract['type']) ?></td>
                        <td><?= e($contract['version']) ?></td>
                        <td>
                            <?php if ($contract['file_path']): ?>
                                <a href="<?= e(base_url('/admin/sozlesmeler/' . $contract['id'] . '/indir')) ?>">İndir</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $contract['is_active'] ? 'Aktif' : 'Pasif' ?>
                            <?= $contract['is_public'] ? ' · Halka Açık' : '' ?>
                        </td>
                        <td><?= e($contract['updated_at']) ?></td>
                        <td class="admin-table-actions">
                            <details>
                                <summary class="btn btn-small">Düzenle</summary>
                                <form method="post" action="<?= e(base_url('/admin/sozlesmeler/' . $contract['id'] . '/guncelle')) ?>" enctype="multipart/form-data" class="form-grid form-grid-compact">
                                    <?= Csrf::field() ?>
                                    <div class="form-field form-field-full">
                                        <label>Başlık</label>
                                        <input type="text" name="title" value="<?= e($contract['title']) ?>" required maxlength="180">
                                    </div>
                                    <div class="form-field">
                                        <label>Tür</label>
                                        <select name="type">
                                            <?php foreach ($types as $key => $label): ?>
                                                <option value="<?= e($key) ?>" <?= $contract['type'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-field">
                                        <label>Versiyon</label>
                                        <input type="text" name="version" value="<?= e($contract['version']) ?>" maxlength="20">
                                    </div>
                                    <div class="form-field">
                                        <label>Yeni Dosya (opsiyonel)</label>
                                        <input type="file" name="file" accept=".pdf,.doc,.docx">
                                    </div>
                                    <div class="form-field form-field-checkbox">
                                        <label><input type="checkbox" name="is_active" <?= $contract['is_active'] ? 'checked' : '' ?>> Aktif</label>
                                    </div>
                                    <div class="form-field form-field-checkbox">
                                        <label><input type="checkbox" name="is_public" <?= $contract['is_public'] ? 'checked' : '' ?>> Halka açık</label>
                                    </div>
                                    <div class="form-field form-field-full">
                                        <label>Açıklama</label>
                                        <textarea name="description" rows="2"><?= e($contract['description'] ?? '') ?></textarea>
                                    </div>
                                    <div class="form-field form-field-full">
                                        <label>Yönetici Notu</label>
                                        <textarea name="admin_note" rows="2"><?= e($contract['admin_note'] ?? '') ?></textarea>
                                    </div>
                                    <div class="form-field">
                                        <button type="submit" class="btn btn-primary btn-small">Kaydet</button>
                                    </div>
                                </form>
                            </details>
                            <form method="post" action="<?= e(base_url('/admin/sozlesmeler/' . $contract['id'] . '/sil')) ?>" onsubmit="return confirm('Bu sözleşmeyi silmek istediğinize emin misiniz?');">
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
