<?php
use App\Helpers\Csrf;
/**
 * @var array<int, array<string, mixed>> $admins
 * @var array<string, string> $roles
 */
?>
<section class="admin-panel">
    <h2>Yeni Kullanıcı Ekle</h2>
    <form method="post" action="<?= e(base_url('/admin/kullanicilar')) ?>" class="form-grid">
        <?= Csrf::field() ?>
        <div class="form-field">
            <label for="name">Ad Soyad</label>
            <input type="text" id="name" name="name" required maxlength="120">
        </div>
        <div class="form-field">
            <label for="email">E-posta</label>
            <input type="email" id="email" name="email" required maxlength="150">
        </div>
        <div class="form-field">
            <label for="password">Şifre (en az 8 karakter)</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <div class="form-field">
            <label for="role">Rol</label>
            <select id="role" name="role">
                <?php foreach ($roles as $key => $label): ?>
                    <option value="<?= e($key) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <button type="submit" class="btn btn-primary">Ekle</button>
        </div>
    </form>
</section>

<section class="admin-panel">
    <h2>Kullanıcılar</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Ad</th>
                <th>E-posta</th>
                <th>Rol</th>
                <th>Durum</th>
                <th>Son Giriş</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?= e($admin['name']) ?></td>
                    <td><?= e($admin['email']) ?></td>
                    <td><?= e($roles[$admin['role']] ?? $admin['role']) ?></td>
                    <td><?= $admin['is_active'] ? 'Aktif' : 'Pasif' ?></td>
                    <td><?= e($admin['last_login_at'] ?? '—') ?></td>
                    <td class="admin-table-actions">
                        <details>
                            <summary class="btn btn-small">Düzenle</summary>
                            <form method="post" action="<?= e(base_url('/admin/kullanicilar/' . $admin['id'] . '/guncelle')) ?>" class="form-grid form-grid-compact">
                                <?= Csrf::field() ?>
                                <div class="form-field">
                                    <label>Rol</label>
                                    <select name="role">
                                        <?php foreach ($roles as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= $admin['role'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-field form-field-checkbox">
                                    <label><input type="checkbox" name="is_active" <?= $admin['is_active'] ? 'checked' : '' ?>> Aktif</label>
                                </div>
                                <div class="form-field form-field-full">
                                    <label>Yeni Şifre (opsiyonel)</label>
                                    <input type="password" name="new_password" minlength="8">
                                </div>
                                <div class="form-field">
                                    <button type="submit" class="btn btn-primary btn-small">Kaydet</button>
                                </div>
                            </form>
                        </details>
                        <?php if ((int) $admin['id'] !== (int) ($_SESSION['admin_id'] ?? 0)): ?>
                            <form method="post" action="<?= e(base_url('/admin/kullanicilar/' . $admin['id'] . '/sil')) ?>" onsubmit="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?');">
                                <?= Csrf::field() ?>
                                <button type="submit" class="btn btn-danger btn-small">Sil</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
