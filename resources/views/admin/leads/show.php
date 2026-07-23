<?php
use App\Helpers\Csrf;
use App\Helpers\Str;

/**
 * @var array<string, mixed> $lead
 * @var array<string, string> $statuses
 * @var array<int, array<string, mixed>> $history
 */
$whatsappPhone = Str::normalizeTurkishPhone($lead['phone']);
?>
<div class="lead-detail-grid">
    <section class="admin-panel">
        <h2>Müşteri Bilgileri</h2>
        <dl class="definition-list">
            <dt>Ad Soyad</dt><dd><?= e($lead['full_name']) ?></dd>
            <dt>Telefon</dt><dd><?= e($lead['phone']) ?></dd>
            <dt>E-posta</dt><dd><?= e($lead['email'] ?? '—') ?></dd>
            <dt>Not</dt><dd><?= e($lead['note'] ?? '—') ?></dd>
        </dl>
        <a class="btn btn-primary" target="_blank" rel="noopener"
           href="https://wa.me/<?= e($whatsappPhone) ?>">WhatsApp Konuşmasını Aç</a>
    </section>

    <section class="admin-panel">
        <h2>Talep Detayları</h2>
        <dl class="definition-list">
            <dt>Talep No</dt><dd><?= e($lead['lead_number'] ?? ('#' . $lead['id'])) ?></dd>
            <dt>Araç</dt><dd><?= e($lead['vehicle_title'] ?? '—') ?></dd>
            <dt>Alış</dt><dd><?= e($lead['pickup_date']) ?> — <?= e(substr((string) $lead['pickup_time'], 0, 5)) ?></dd>
            <dt>İade</dt><dd><?= e($lead['return_date']) ?> — <?= e(substr((string) $lead['return_time'], 0, 5)) ?></dd>
            <dt>Teslim Alma</dt><dd><?= e($lead['pickup_location']) ?></dd>
            <dt>Teslim Etme</dt><dd><?= e($lead['return_location']) ?></dd>
            <dt>Oluşturulma</dt><dd><?= e($lead['created_at']) ?></dd>
            <dt>Talep Kaynağı</dt><dd><?= e($lead['source']) ?></dd>
        </dl>
    </section>

    <section class="admin-panel">
        <h2>Durum Güncelle</h2>
        <form method="post" action="<?= e(base_url('/admin/talepler/' . $lead['id'] . '/durum')) ?>" class="form-grid form-grid-compact">
            <?= Csrf::field() ?>
            <div class="form-field">
                <label for="status">Durum</label>
                <select id="status" name="status">
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $lead['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field form-field-full">
                <label for="note">Not (opsiyonel)</label>
                <input type="text" id="note" name="note" maxlength="500">
            </div>
            <div class="form-field">
                <button type="submit" class="btn btn-primary">Güncelle</button>
            </div>
        </form>

        <h3>Durum Geçmişi</h3>
        <?php if (empty($history)): ?>
            <p class="admin-empty">Henüz durum değişikliği yok.</p>
        <?php else: ?>
            <ul class="timeline">
                <?php foreach ($history as $entry): ?>
                    <li>
                        <strong><?= e($statuses[$entry['status']] ?? $entry['status']) ?></strong>
                        <span><?= e($entry['created_at']) ?> · <?= e($entry['admin_name'] ?? 'Sistem') ?></span>
                        <?php if (!empty($entry['note'])): ?><p><?= e($entry['note']) ?></p><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <h2>Yönetici Notları</h2>
        <form method="post" action="<?= e(base_url('/admin/talepler/' . $lead['id'] . '/not')) ?>">
            <?= Csrf::field() ?>
            <textarea name="admin_notes" rows="4" style="width:100%;"><?= e($lead['admin_notes'] ?? '') ?></textarea>
            <div class="admin-form-actions">
                <button type="submit" class="btn btn-primary">Notu Kaydet</button>
            </div>
        </form>
    </section>

    <section class="admin-panel">
        <h2>KVKK</h2>
        <p class="form-hint">
            Müşteri talebi tamamlandıktan veya iptal edildikten sonra kişisel verileri
            anonimleştirebilirsiniz. Bu işlem geri alınamaz.
        </p>
        <form method="post" action="<?= e(base_url('/admin/talepler/' . $lead['id'] . '/anonimlestir')) ?>"
              onsubmit="return confirm('Bu talebin kişisel verilerini anonimleştirmek istediğinize emin misiniz? Bu işlem geri alınamaz.');">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-danger" <?= $lead['anonymized_at'] ? 'disabled' : '' ?>>
                <?= $lead['anonymized_at'] ? 'Anonimleştirildi (' . e($lead['anonymized_at']) . ')' : 'Kişisel Verileri Anonimleştir' ?>
            </button>
        </form>
    </section>
</div>
