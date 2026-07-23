<?php
use App\Helpers\Csrf;
use App\Services\ImageUploadService;

/** @var array<string, mixed> $settings */
$s = static fn (string $key, mixed $default = '') => e((string) ($settings[$key] ?? $default));
?>
<form method="post" action="<?= e(base_url('/admin/ayarlar')) ?>" enctype="multipart/form-data">
    <?= Csrf::field() ?>

    <section class="admin-panel">
        <h2>İşletme Bilgileri</h2>
        <div class="form-grid">
            <div class="form-field">
                <label for="business_name">İşletme Adı</label>
                <input type="text" id="business_name" name="business_name" value="<?= $s('business_name') ?>" maxlength="150">
            </div>
            <div class="form-field">
                <label for="business_mode">İşletme Modu</label>
                <select id="business_mode" name="business_mode">
                    <?php foreach (['rental' => 'Rent a Car', 'gallery' => 'Oto Galeri', 'hybrid' => 'Karma (Kiralık + Satılık)'] as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($settings['business_mode'] ?? 'rental') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="form-hint">Bu ayar, ileride galeri/hibrit moda geçişte kullanılacak yapısal bir seçimdir.</p>
            </div>
            <div class="form-field">
                <label for="phone">Telefon</label>
                <input type="text" id="phone" name="phone" value="<?= $s('phone') ?>" maxlength="30">
            </div>
            <div class="form-field">
                <label for="whatsapp_number">WhatsApp (uluslararası format)</label>
                <input type="text" id="whatsapp_number" name="whatsapp_number" value="<?= $s('whatsapp_number') ?>" maxlength="20" placeholder="905XXXXXXXXX">
            </div>
            <div class="form-field">
                <label for="city">Şehir</label>
                <input type="text" id="city" name="city" value="<?= $s('city') ?>" maxlength="80">
            </div>
            <div class="form-field">
                <label for="country">Ülke</label>
                <input type="text" id="country" name="country" value="<?= $s('country') ?>" maxlength="80">
            </div>
            <div class="form-field form-field-full">
                <label for="address">Adres</label>
                <textarea id="address" name="address" rows="2"><?= $s('address') ?></textarea>
            </div>
            <div class="form-field form-field-full">
                <label for="service_area_description">Hizmet Bölgesi Açıklaması</label>
                <textarea id="service_area_description" name="service_area_description" rows="2"><?= $s('service_area_description') ?></textarea>
            </div>
        </div>
    </section>

    <section class="admin-panel">
        <h2>Marka / Görsel Kimlik</h2>
        <div class="form-grid">
            <div class="form-field form-field-full">
                <label>Logo</label>
                <?php if (!empty($settings['logo_path'])): ?>
                    <img class="logo-preview" src="<?= e(ImageUploadService::url($settings['logo_path'], 'medium') ?? base_url('/uploads/' . $settings['logo_path'])) ?>" alt="Logo">
                <?php endif; ?>
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-field">
                <label for="color_primary"><span class="color-swatch" style="background:<?= $s('color_primary', '#1b1f27') ?>"></span>Ana Renk</label>
                <input type="text" id="color_primary" name="color_primary" value="<?= $s('color_primary', '#1b1f27') ?>" maxlength="20">
            </div>
            <div class="form-field">
                <label for="color_secondary"><span class="color-swatch" style="background:<?= $s('color_secondary', '#2c3340') ?>"></span>İkincil Renk</label>
                <input type="text" id="color_secondary" name="color_secondary" value="<?= $s('color_secondary', '#2c3340') ?>" maxlength="20">
            </div>
            <div class="form-field">
                <label for="color_accent"><span class="color-swatch" style="background:<?= $s('color_accent', '#ff6a00') ?>"></span>Vurgu Rengi</label>
                <input type="text" id="color_accent" name="color_accent" value="<?= $s('color_accent', '#ff6a00') ?>" maxlength="20">
            </div>
        </div>
    </section>

    <section class="admin-panel">
        <h2>Sosyal Medya</h2>
        <div class="form-grid">
            <div class="form-field">
                <label for="social_instagram">Instagram</label>
                <input type="url" id="social_instagram" name="social_instagram" value="<?= $s('social_instagram') ?>">
            </div>
            <div class="form-field">
                <label for="social_facebook">Facebook</label>
                <input type="url" id="social_facebook" name="social_facebook" value="<?= $s('social_facebook') ?>">
            </div>
            <div class="form-field">
                <label for="social_youtube">YouTube</label>
                <input type="url" id="social_youtube" name="social_youtube" value="<?= $s('social_youtube') ?>">
            </div>
            <div class="form-field">
                <label for="social_tiktok">TikTok</label>
                <input type="url" id="social_tiktok" name="social_tiktok" value="<?= $s('social_tiktok') ?>">
            </div>
        </div>
    </section>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
    </div>
</form>
