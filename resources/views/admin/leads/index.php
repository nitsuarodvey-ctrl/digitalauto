<?php
/**
 * @var array<int, array<string, mixed>> $leads
 * @var array<string, mixed> $filters
 * @var array<string, string> $statuses
 * @var int $page
 * @var int $totalPages
 */
?>
<section class="admin-panel">
    <form method="get" action="<?= e(base_url('/admin/talepler')) ?>" class="form-grid form-grid-filters">
        <div class="form-field">
            <label for="q">Ara</label>
            <input type="text" id="q" name="q" value="<?= e($filters['search']) ?>" placeholder="Ad, telefon veya talep no">
        </div>
        <div class="form-field">
            <label for="status">Durum</label>
            <select id="status" name="status">
                <option value="">Tümü</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $filters['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <button type="submit" class="btn btn-primary">Filtrele</button>
        </div>
    </form>
</section>

<section class="admin-panel">
    <?php if (empty($leads)): ?>
        <p class="admin-empty">Kayıtlı talep yok.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Talep No</th>
                    <th>Müşteri</th>
                    <th>Araç</th>
                    <th>Alış / İade</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                    <tr>
                        <td><?= e($lead['lead_number'] ?? ('#' . $lead['id'])) ?></td>
                        <td><?= e($lead['full_name']) ?><br><small><?= e($lead['phone']) ?></small></td>
                        <td><?= e($lead['vehicle_title'] ?? '—') ?></td>
                        <td><?= e($lead['pickup_date']) ?> → <?= e($lead['return_date']) ?></td>
                        <td><span class="status-badge status-<?= e($lead['status']) ?>"><?= e($statuses[$lead['status']] ?? $lead['status']) ?></span></td>
                        <td><?= e($lead['created_at']) ?></td>
                        <td><a class="btn btn-small" href="<?= e(base_url('/admin/talepler/' . $lead['id'])) ?>">Detay</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav class="admin-pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="<?= $i === $page ? 'is-active' : '' ?>"
                       href="<?= e(base_url('/admin/talepler?sayfa=' . $i . '&q=' . rawurlencode($filters['search']) . '&status=' . rawurlencode($filters['status']))) ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
