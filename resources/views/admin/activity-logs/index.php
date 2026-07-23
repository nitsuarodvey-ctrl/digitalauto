<?php
/**
 * @var array<int, array<string, mixed>> $logs
 * @var int $page
 * @var int $totalPages
 */
?>
<section class="admin-panel">
    <?php if (empty($logs)): ?>
        <p class="admin-empty">Henüz kayıtlı bir işlem yok.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>Yönetici</th>
                    <th>İşlem</th>
                    <th>Varlık</th>
                    <th>Açıklama</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= e($log['created_at']) ?></td>
                        <td><?= e($log['admin_name'] ?? 'Sistem') ?></td>
                        <td><?= e($log['action']) ?></td>
                        <td><?= e(($log['entity_type'] ?? '') . ($log['entity_id'] ? ' #' . $log['entity_id'] : '')) ?></td>
                        <td><?= e($log['description'] ?? '') ?></td>
                        <td><?= e($log['ip_address'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav class="admin-pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="<?= $i === $page ? 'is-active' : '' ?>" href="<?= e(base_url('/admin/islem-kayitlari?sayfa=' . $i)) ?>"><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
