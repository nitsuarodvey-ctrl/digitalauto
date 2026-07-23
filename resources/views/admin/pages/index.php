<?php
use App\Helpers\Csrf;
/** @var array<int, array<string, mixed>> $pages */
?>
<div class="admin-panel-header">
    <a class="btn btn-primary" href="<?= e(base_url('/admin/sayfalar/yeni')) ?>">+ Yeni Sayfa</a>
</div>

<section class="admin-panel">
    <?php if (empty($pages)): ?>
        <p class="admin-empty">Henüz sayfa eklenmedi.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Başlık</th>
                    <th>Slug</th>
                    <th>Durum</th>
                    <th>Güncellenme</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pages as $page): ?>
                    <tr>
                        <td><?= e($page['title']) ?></td>
                        <td>/<?= e($page['slug']) ?></td>
                        <td><?= $page['is_published'] ? 'Yayında' : 'Taslak' ?></td>
                        <td><?= e($page['updated_at']) ?></td>
                        <td class="admin-table-actions">
                            <a class="btn btn-small" href="<?= e(base_url('/admin/sayfalar/' . $page['id'] . '/duzenle')) ?>">Düzenle</a>
                            <form method="post" action="<?= e(base_url('/admin/sayfalar/' . $page['id'] . '/sil')) ?>" onsubmit="return confirm('Bu sayfayı silmek istediğinize emin misiniz?');">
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
