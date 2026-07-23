<?php
/**
 * @var array<string, int> $stats
 * @var array<int, array<string, mixed>> $recentActivity
 * @var array<int, array<string, mixed>> $recentLeads
 * @var array<int, array<string, mixed>> $topVehicles
 * @var array<int, array<string, mixed>> $leadSources
 */
?>
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-label">Toplam Aktif Araç</span>
        <span class="stat-value"><?= (int) $stats['active_vehicles'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Toplam Talep</span>
        <span class="stat-value"><?= (int) $stats['total_leads'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Yeni Talepler</span>
        <span class="stat-value"><?= (int) $stats['new_leads'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">İletişime Geçilenler</span>
        <span class="stat-value"><?= (int) $stats['contacted_leads'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Rezerve Edilenler</span>
        <span class="stat-value"><?= (int) $stats['reserved_leads'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Tamamlanan Kiralamalar</span>
        <span class="stat-value"><?= (int) $stats['completed_leads'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Son 7 Gün Talep</span>
        <span class="stat-value"><?= (int) $stats['leads_last_7_days'] ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Son 30 Gün Talep</span>
        <span class="stat-value"><?= (int) $stats['leads_last_30_days'] ?></span>
    </div>
</div>

<div class="lead-detail-grid" style="margin-top:20px;">
    <section class="admin-panel">
        <h2>Son Talepler</h2>
        <?php if (empty($recentLeads)): ?>
            <p class="admin-empty">Henüz talep yok.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead><tr><th>Talep No</th><th>Müşteri</th><th>Araç</th><th>Tarih</th></tr></thead>
                <tbody>
                <?php foreach ($recentLeads as $lead): ?>
                    <tr>
                        <td><a href="<?= e(base_url('/admin/talepler/' . $lead['id'])) ?>"><?= e($lead['lead_number'] ?? ('#' . $lead['id'])) ?></a></td>
                        <td><?= e($lead['full_name']) ?></td>
                        <td><?= e($lead['vehicle_title'] ?? '—') ?></td>
                        <td><?= e($lead['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <h2>En Çok Talep Alan Araçlar</h2>
        <?php if (empty($topVehicles)): ?>
            <p class="admin-empty">Henüz veri yok.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead><tr><th>Araç</th><th>Talep Sayısı</th></tr></thead>
                <tbody>
                <?php foreach ($topVehicles as $row): ?>
                    <tr><td><?= e($row['title']) ?></td><td><?= (int) $row['lead_count'] ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <h2>Talep Kaynakları</h2>
        <?php if (empty($leadSources)): ?>
            <p class="admin-empty">Henüz veri yok.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead><tr><th>Kaynak</th><th>Adet</th></tr></thead>
                <tbody>
                <?php foreach ($leadSources as $row): ?>
                    <tr><td><?= e($row['source']) ?></td><td><?= (int) $row['total'] ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <h2>Son İşlemler</h2>
        <?php if (empty($recentActivity)): ?>
            <p class="admin-empty">Henüz kayıtlı bir işlem yok.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Yönetici</th>
                        <th>İşlem</th>
                        <th>Açıklama</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentActivity as $row): ?>
                        <tr>
                            <td><?= e($row['created_at']) ?></td>
                            <td><?= e($row['admin_name'] ?? 'Sistem') ?></td>
                            <td><?= e($row['action']) ?></td>
                            <td><?= e($row['description'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>
