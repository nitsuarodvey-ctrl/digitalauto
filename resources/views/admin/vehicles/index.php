<?php
use App\Helpers\Csrf;
/**
 * @var array<int, array<string, mixed>> $vehicles
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $brands
 * @var array<string, mixed> $filters
 * @var int $page
 * @var int $totalPages
 */
$statusLabels = [
    'active' => 'Aktif',
    'rented' => 'Kirada',
    'maintenance' => 'Bakımda',
    'inactive' => 'Pasif',
];
?>
<div class="admin-panel-header">
    <a class="btn btn-primary" href="<?= e(base_url('/admin/araclar/yeni')) ?>">+ Yeni Araç</a>
</div>

<section class="admin-panel">
    <form method="get" action="<?= e(base_url('/admin/araclar')) ?>" class="form-grid form-grid-filters">
        <div class="form-field">
            <label for="q">Ara</label>
            <input type="text" id="q" name="q" value="<?= e($filters['search']) ?>" placeholder="Başlık veya model">
        </div>
        <div class="form-field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Tümü</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="brand_id">Marka</label>
            <select id="brand_id" name="brand_id">
                <option value="">Tümü</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int) $brand['id'] ?>" <?= (int) $filters['brand_id'] === (int) $brand['id'] ? 'selected' : '' ?>>
                        <?= e($brand['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="publish_status">Yayın Durumu</label>
            <select id="publish_status" name="publish_status">
                <option value="">Tümü</option>
                <option value="published" <?= $filters['publish_status'] === 'published' ? 'selected' : '' ?>>Yayında</option>
                <option value="draft" <?= $filters['publish_status'] === 'draft' ? 'selected' : '' ?>>Taslak</option>
            </select>
        </div>
        <div class="form-field">
            <button type="submit" class="btn btn-primary">Filtrele</button>
        </div>
    </form>
</section>

<section class="admin-panel">
    <?php if (empty($vehicles)): ?>
        <p class="admin-empty">Kayıt bulunamadı.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Başlık</th>
                    <th>Marka / Model</th>
                    <th>Kategori</th>
                    <th>Yayın</th>
                    <th>Operasyon</th>
                    <th>Öne Çıkan</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicles as $vehicle): ?>
                    <tr>
                        <td><?= e($vehicle['title']) ?></td>
                        <td><?= e(($vehicle['brand_name'] ?? '—') . ' / ' . $vehicle['model']) ?></td>
                        <td><?= e($vehicle['category_name'] ?? '—') ?></td>
                        <td><?= $vehicle['publish_status'] === 'published' ? 'Yayında' : 'Taslak' ?></td>
                        <td><?= e($statusLabels[$vehicle['operational_status']] ?? $vehicle['operational_status']) ?></td>
                        <td><?= $vehicle['is_featured'] ? 'Evet' : '—' ?></td>
                        <td class="admin-table-actions">
                            <a class="btn btn-small" href="<?= e(base_url('/admin/araclar/' . $vehicle['id'] . '/duzenle')) ?>">Düzenle</a>
                            <form method="post" action="<?= e(base_url('/admin/araclar/' . $vehicle['id'] . '/sil')) ?>" onsubmit="return confirm('Bu aracı silmek istediğinize emin misiniz?');">
                                <?= Csrf::field() ?>
                                <button type="submit" class="btn btn-danger btn-small">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav class="admin-pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="<?= $i === $page ? 'is-active' : '' ?>"
                       href="<?= e(base_url('/admin/araclar?sayfa=' . $i
                            . '&q=' . rawurlencode($filters['search'])
                            . '&category_id=' . (int) $filters['category_id']
                            . '&brand_id=' . (int) $filters['brand_id']
                            . '&publish_status=' . rawurlencode($filters['publish_status']))) ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
