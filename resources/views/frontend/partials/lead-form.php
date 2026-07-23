<?php
use App\Helpers\Csrf;
use App\Models\Vehicle;

/**
 * Yeniden kullanilabilir talep formu parcasi.
 * Ana sayfa, arac detay sayfasi ve iletisim sayfasinda kullanilir.
 *
 * @var array<string, mixed>|null $preselectedVehicle Onceden secili arac (arac detay sayfasinda)
 */
$preselectedVehicle ??= null;

$vehicleOptions = $preselectedVehicle !== null
    ? [$preselectedVehicle]
    : Vehicle::paginateForFrontend([], 1, 100);
?>
<form class="lead-form" data-lead-form action="<?= e(base_url('/talep-olustur')) ?>" method="post" novalidate>
    <?= Csrf::field() ?>

    <!-- Honeypot: gercek kullanicilar bu alani gormez/doldurmaz -->
    <div class="lead-form-honeypot" aria-hidden="true">
        <label for="website">Web siteniz</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="lead-form-grid">
        <div class="form-field form-field-full">
            <label for="lf_vehicle_id">Araç *</label>
            <?php if ($preselectedVehicle !== null): ?>
                <input type="hidden" name="vehicle_id" value="<?= (int) $preselectedVehicle['id'] ?>">
                <input type="text" value="<?= e($preselectedVehicle['title']) ?>" disabled>
            <?php else: ?>
                <select id="lf_vehicle_id" name="vehicle_id" required>
                    <option value="">Araç seçiniz</option>
                    <?php foreach ($vehicleOptions as $option): ?>
                        <option value="<?= (int) $option['id'] ?>"><?= e($option['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <div class="form-field">
            <label for="lf_pickup_date">Alış Tarihi *</label>
            <input type="date" id="lf_pickup_date" name="pickup_date" required>
        </div>
        <div class="form-field">
            <label for="lf_pickup_time">Alış Saati *</label>
            <input type="time" id="lf_pickup_time" name="pickup_time" required value="10:00">
        </div>
        <div class="form-field">
            <label for="lf_return_date">İade Tarihi *</label>
            <input type="date" id="lf_return_date" name="return_date" required>
        </div>
        <div class="form-field">
            <label for="lf_return_time">İade Saati *</label>
            <input type="time" id="lf_return_time" name="return_time" required value="10:00">
        </div>

        <div class="form-field">
            <label for="lf_pickup_location">Teslim Alma Noktası *</label>
            <input type="text" id="lf_pickup_location" name="pickup_location" required maxlength="150" placeholder="Örn: Adnan Menderes Havalimanı">
        </div>
        <div class="form-field">
            <label for="lf_return_location">Teslim Etme Noktası *</label>
            <input type="text" id="lf_return_location" name="return_location" required maxlength="150" placeholder="Örn: Konak">
        </div>

        <div class="form-field">
            <label for="lf_full_name">Ad Soyad *</label>
            <input type="text" id="lf_full_name" name="full_name" required maxlength="150">
        </div>
        <div class="form-field">
            <label for="lf_phone">Telefon *</label>
            <input type="tel" id="lf_phone" name="phone" required maxlength="30" placeholder="05XX XXX XX XX">
        </div>
        <div class="form-field">
            <label for="lf_email">E-posta (opsiyonel)</label>
            <input type="email" id="lf_email" name="email" maxlength="150">
        </div>

        <div class="form-field form-field-full">
            <label for="lf_note">Ek Not (opsiyonel)</label>
            <textarea id="lf_note" name="note" rows="2" maxlength="500"></textarea>
        </div>

        <div class="form-field form-field-full form-field-checkbox">
            <label>
                <input type="checkbox" name="kvkk_consent" required>
                <a href="<?= e(base_url('/kvkk-aydinlatma-metni')) ?>" target="_blank" rel="noopener">KVKK Aydınlatma Metni</a>'ni
                okudum, kişisel verilerimin işlenmesini kabul ediyorum. *
            </label>
        </div>
    </div>

    <div class="lead-form-messages" data-lead-form-message hidden></div>

    <button type="submit" class="btn btn-primary btn-block lead-form-submit">Teklif Al</button>
</form>
