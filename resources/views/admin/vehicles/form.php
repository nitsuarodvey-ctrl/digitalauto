<?php
use App\Helpers\Csrf;
use App\Services\ImageUploadService;
use App\Services\VehicleService;

/**
 * @var array<string, mixed>|null $vehicle
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $brands
 * @var array<int, array<string, mixed>> $features
 * @var array<int, int> $selectedFeatureIds
 * @var array<int, string> $selectedDeliveryOptions
 * @var array<int, array<string, mixed>> $images
 */
$isEdit = $vehicle !== null;
$action = $isEdit ? base_url('/admin/araclar/' . $vehicle['id'] . '/guncelle') : base_url('/admin/araclar');
$v = static fn (string $key, mixed $default = '') => e((string) ($vehicle[$key] ?? $default));
?>
<div class="admin-tabs" data-tabs>
    <button type="button" class="admin-tab is-active" data-tab-target="general">Genel Bilgiler</button>
    <button type="button" class="admin-tab" data-tab-target="specs">Özellikler &amp; Teslimat</button>
    <button type="button" class="admin-tab" data-tab-target="seo">SEO</button>
    <?php if ($isEdit): ?>
        <button type="button" class="admin-tab" data-tab-target="media">Medya (<?= count($images) ?>)</button>
    <?php endif; ?>
</div>

<form method="post" action="<?= e($action) ?>">
    <?= Csrf::field() ?>

    <div class="tab-panel" data-tab-panel="general">
        <div class="form-grid">
            <div class="form-field">
                <label for="title">Araç Başlığı *</label>
                <input type="text" id="title" name="title" required maxlength="150" value="<?= $v('title') ?>">
            </div>
            <div class="form-field">
                <label for="brand_id">Marka</label>
                <select id="brand_id" name="brand_id">
                    <option value="">Seçiniz</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= (int) $brand['id'] ?>" <?= (int) ($vehicle['brand_id'] ?? 0) === (int) $brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="model">Model *</label>
                <input type="text" id="model" name="model" required maxlength="100" value="<?= $v('model') ?>">
            </div>
            <div class="form-field">
                <label for="package">Paket</label>
                <input type="text" id="package" name="package" maxlength="100" value="<?= $v('package') ?>" placeholder="Örn: 1.6 Multijet Otomatik">
            </div>
            <div class="form-field">
                <label for="model_year">Model Yılı</label>
                <input type="number" id="model_year" name="model_year" min="1990" max="2100" value="<?= $v('model_year') ?>">
            </div>
            <div class="form-field">
                <label for="category_id">Araç Sınıfı</label>
                <select id="category_id" name="category_id">
                    <option value="">Seçiniz</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (int) ($vehicle['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="publish_status">Yayın Durumu</label>
                <select id="publish_status" name="publish_status">
                    <option value="draft" <?= ($vehicle['publish_status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Taslak</option>
                    <option value="published" <?= ($vehicle['publish_status'] ?? '') === 'published' ? 'selected' : '' ?>>Yayında</option>
                </select>
            </div>
            <div class="form-field">
                <label for="operational_status">İç Operasyon Durumu</label>
                <select id="operational_status" name="operational_status">
                    <?php foreach (['active' => 'Aktif', 'rented' => 'Kirada', 'maintenance' => 'Bakımda', 'inactive' => 'Pasif'] as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($vehicle['operational_status'] ?? 'active') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="form-hint">Bu bilgi yalnızca panelde görünür, halka açık sayfalarda gösterilmez.</p>
            </div>
            <div class="form-field form-field-checkbox">
                <label><input type="checkbox" name="is_featured" <?= !empty($vehicle['is_featured']) ? 'checked' : '' ?>> Öne çıkan araç</label>
            </div>
            <div class="form-field">
                <label for="sort_order">Sıralama Değeri</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= $v('sort_order', 0) ?>">
            </div>
            <div class="form-field">
                <label for="price_per_day">Günlük Fiyat (TL, opsiyonel)</label>
                <input type="text" id="price_per_day" name="price_per_day" value="<?= $v('price_per_day') ?>" placeholder="Boş bırakılırsa 'teklif alın' gösterilir">
            </div>
            <div class="form-field form-field-full">
                <label for="short_description">Kısa Açıklama</label>
                <textarea id="short_description" name="short_description" maxlength="300" rows="2"><?= $v('short_description') ?></textarea>
            </div>
            <div class="form-field form-field-full">
                <label for="full_description">Detaylı Açıklama</label>
                <textarea id="full_description" name="full_description" rows="6"><?= $v('full_description') ?></textarea>
            </div>
        </div>
    </div>

    <div class="tab-panel" data-tab-panel="specs" hidden>
        <div class="form-grid">
            <div class="form-field">
                <label for="body_type">Kasa Tipi</label>
                <select id="body_type" name="body_type">
                    <option value="">Seçiniz</option>
                    <?php foreach (VehicleService::BODY_TYPES as $type): ?>
                        <option value="<?= e($type) ?>" <?= ($vehicle['body_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="fuel_type">Yakıt</label>
                <select id="fuel_type" name="fuel_type">
                    <option value="">Seçiniz</option>
                    <?php foreach (VehicleService::FUEL_TYPES as $type): ?>
                        <option value="<?= e($type) ?>" <?= ($vehicle['fuel_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="transmission">Vites</label>
                <select id="transmission" name="transmission">
                    <option value="">Seçiniz</option>
                    <?php foreach (VehicleService::TRANSMISSIONS as $type): ?>
                        <option value="<?= e($type) ?>" <?= ($vehicle['transmission'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="seats">Koltuk Sayısı</label>
                <input type="number" id="seats" name="seats" min="1" max="60" value="<?= $v('seats') ?>">
            </div>
            <div class="form-field">
                <label for="doors">Kapı Sayısı</label>
                <input type="number" id="doors" name="doors" min="1" max="6" value="<?= $v('doors') ?>">
            </div>
            <div class="form-field">
                <label for="luggage_info">Bagaj Bilgisi</label>
                <input type="text" id="luggage_info" name="luggage_info" maxlength="120" value="<?= $v('luggage_info') ?>" placeholder="Örn: 2 büyük valiz">
            </div>
            <div class="form-field">
                <label for="air_conditioning">Klima Bilgisi</label>
                <input type="text" id="air_conditioning" name="air_conditioning" maxlength="120" value="<?= $v('air_conditioning') ?>" placeholder="Örn: Çift Zon Klima">
            </div>
            <div class="form-field">
                <label for="daily_km_limit">Günlük Kilometre Sınırı</label>
                <input type="text" id="daily_km_limit" name="daily_km_limit" maxlength="60" value="<?= $v('daily_km_limit') ?>" placeholder="Örn: 300 km veya Sınırsız">
            </div>
            <div class="form-field">
                <label for="min_driver_age">Minimum Sürücü Yaşı</label>
                <input type="number" id="min_driver_age" name="min_driver_age" min="18" max="99" value="<?= $v('min_driver_age') ?>">
            </div>
            <div class="form-field">
                <label for="min_license_years">Minimum Ehliyet Süresi (yıl)</label>
                <input type="number" id="min_license_years" name="min_license_years" min="0" max="60" value="<?= $v('min_license_years') ?>">
            </div>
            <div class="form-field form-field-full">
                <label for="deposit_info">Depozito Açıklaması</label>
                <textarea id="deposit_info" name="deposit_info" rows="2"><?= $v('deposit_info') ?></textarea>
            </div>
            <div class="form-field form-field-full">
                <label for="rental_terms_summary">Kiralama Koşulu Özeti</label>
                <textarea id="rental_terms_summary" name="rental_terms_summary" rows="3"><?= $v('rental_terms_summary') ?></textarea>
            </div>

            <div class="form-field form-field-full">
                <label>Teslimat Seçenekleri</label>
                <div class="checkbox-grid">
                    <?php foreach (VehicleService::DELIVERY_OPTIONS as $key => $label): ?>
                        <label class="checkbox-chip">
                            <input type="checkbox" name="delivery_options[]" value="<?= e($key) ?>" <?= in_array($key, $selectedDeliveryOptions, true) ? 'checked' : '' ?>>
                            <?= e($label) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-field form-field-full">
                <label>Öne Çıkan Özellikler</label>
                <?php if (empty($features)): ?>
                    <p class="admin-empty">Henüz özellik tanımlı değil.</p>
                <?php else: ?>
                    <div class="checkbox-grid">
                        <?php foreach ($features as $feature): ?>
                            <label class="checkbox-chip">
                                <input type="checkbox" name="feature_ids[]" value="<?= (int) $feature['id'] ?>" <?= in_array((int) $feature['id'], $selectedFeatureIds, true) ? 'checked' : '' ?>>
                                <?= e($feature['name']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="tab-panel" data-tab-panel="seo" hidden>
        <div class="form-grid">
            <div class="form-field form-field-full">
                <label for="seo_title">SEO Başlığı</label>
                <input type="text" id="seo_title" name="seo_title" maxlength="160" value="<?= $v('seo_title') ?>">
            </div>
            <div class="form-field form-field-full">
                <label for="seo_description">SEO Açıklaması</label>
                <textarea id="seo_description" name="seo_description" maxlength="300" rows="3"><?= $v('seo_description') ?></textarea>
            </div>
            <?php if ($isEdit): ?>
                <div class="form-field form-field-full">
                    <label>URL Slug</label>
                    <input type="text" value="<?= $v('slug') ?>" disabled>
                    <p class="form-hint">Slug, başlık değiştirildiğinde otomatik güncellenir.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">Kaydet</button>
        <a class="btn" href="<?= e(base_url('/admin/araclar')) ?>">Listeye Dön</a>
    </div>
</form>

<?php if ($isEdit): ?>
    <div class="tab-panel" data-tab-panel="media" hidden>
        <section class="admin-panel" data-image-manager data-vehicle-id="<?= (int) $vehicle['id'] ?>" data-csrf="<?= e(\App\Helpers\Csrf::token()) ?>">
            <h2>Fotoğraflar</h2>
            <p class="form-hint">Sürükleyerek sıralayabilir, kapak fotoğrafını seçebilir veya silebilirsiniz.</p>

            <div class="image-grid" data-image-grid>
                <?php foreach ($images as $image): ?>
                    <?php if ($image['type'] === 'photo'): ?>
                        <div class="image-card" draggable="true" data-image-id="<?= (int) $image['id'] ?>">
                            <img src="<?= e(ImageUploadService::url($image['file_path'], 'small')) ?>" alt="<?= e($image['alt_text'] ?? '') ?>" loading="lazy">
                            <div class="image-card-actions">
                                <button type="button" class="btn btn-small" data-action="set-cover" <?= $image['is_cover'] ? 'disabled' : '' ?>>
                                    <?= $image['is_cover'] ? 'Kapak' : 'Kapak Yap' ?>
                                </button>
                                <button type="button" class="btn btn-danger btn-small" data-action="delete-image">Sil</button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <form data-upload-form class="upload-dropzone">
                <label for="photo-input">Fotoğraf Yükle (JPEG/PNG/WebP, maks. 8MB)</label>
                <input type="file" id="photo-input" name="photo" accept="image/jpeg,image/png,image/webp" multiple>
            </form>

            <h2>Videolar</h2>
            <div class="video-list" data-video-list>
                <?php foreach ($images as $image): ?>
                    <?php if ($image['type'] === 'video'): ?>
                        <div class="video-item">
                            <a href="<?= e($image['video_url']) ?>" target="_blank" rel="noopener"><?= e($image['video_url']) ?></a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <form data-video-form class="form-grid form-grid-compact">
                <div class="form-field form-field-full">
                    <label for="video_url">YouTube veya Harici Video Bağlantısı</label>
                    <input type="url" id="video_url" name="video_url" placeholder="https://youtube.com/...">
                </div>
                <div class="form-field">
                    <button type="submit" class="btn btn-primary">Video Ekle</button>
                </div>
            </form>
        </section>
    </div>
<?php endif; ?>

<script src="<?= e(asset('js/vehicle-form.js')) ?>"></script>
