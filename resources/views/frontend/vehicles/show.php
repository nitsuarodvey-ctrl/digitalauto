<?php
use App\Models\Faq;
use App\Services\ImageUploadService;
use App\Services\VehicleService;

/**
 * @var array<string, mixed> $vehicle
 * @var array<int, array<string, mixed>> $images
 * @var array<int, array<string, mixed>> $features
 * @var array<int, array{key:string, label:string}> $deliveryOptions
 * @var array<int, array<string, mixed>> $similarVehicles
 */
$photos = array_values(array_filter($images, static fn ($img) => $img['type'] === 'photo'));
$videos = array_values(array_filter($images, static fn ($img) => $img['type'] === 'video'));
$mainPhoto = $photos[0] ?? null;
$mainPhotoUrl = $mainPhoto ? ImageUploadService::url($mainPhoto['file_path'], 'large') : asset('images/vehicle-placeholder.svg');

$specs = [
    'Marka / Model' => trim(($vehicle['brand_name'] ?? '') . ' ' . $vehicle['model']),
    'Paket' => $vehicle['package'],
    'Model Yılı' => $vehicle['model_year'],
    'Kasa Tipi' => $vehicle['body_type'],
    'Yakıt' => $vehicle['fuel_type'],
    'Vites' => $vehicle['transmission'],
    'Koltuk Sayısı' => $vehicle['seats'],
    'Kapı Sayısı' => $vehicle['doors'],
    'Bagaj Bilgisi' => $vehicle['luggage_info'],
    'Klima' => $vehicle['air_conditioning'],
    'Günlük Kilometre Sınırı' => $vehicle['daily_km_limit'],
    'Minimum Sürücü Yaşı' => $vehicle['min_driver_age'],
    'Minimum Ehliyet Süresi' => $vehicle['min_license_years'] ? $vehicle['min_license_years'] . ' yıl' : null,
];
?>
<div class="container">
    <div class="vehicle-detail-grid">
        <div>
            <div data-vehicle-gallery>
                <img class="vehicle-gallery-main" data-gallery-main src="<?= e($mainPhotoUrl) ?>" alt="<?= e($mainPhoto['alt_text'] ?? $vehicle['title']) ?>">
                <?php if (count($photos) > 1): ?>
                    <div class="vehicle-gallery-thumbs">
                        <?php foreach ($photos as $index => $photo): ?>
                            <img data-gallery-thumb
                                 class="<?= $index === 0 ? 'is-active' : '' ?>"
                                 src="<?= e(ImageUploadService::url($photo['file_path'], 'small')) ?>"
                                 data-full="<?= e(ImageUploadService::url($photo['file_path'], 'large')) ?>"
                                 alt="<?= e($photo['alt_text'] ?? $vehicle['title']) ?>"
                                 loading="lazy">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php foreach ($videos as $video): ?>
                <?php $embedUrl = $video['video_source'] === 'youtube' ? VehicleService::youtubeEmbedUrl($video['video_url']) : null; ?>
                <?php if ($embedUrl): ?>
                    <div class="vehicle-video-embed">
                        <iframe src="<?= e($embedUrl) ?>" loading="lazy" allowfullscreen title="Araç videosu"></iframe>
                    </div>
                <?php else: ?>
                    <p><a href="<?= e($video['video_url']) ?>" target="_blank" rel="noopener">Araç videosunu izleyin</a></p>
                <?php endif; ?>
            <?php endforeach; ?>

            <h1 style="margin-top:24px;"><?= e($vehicle['title']) ?></h1>
            <?php if (!empty($vehicle['short_description'])): ?><p><?= e($vehicle['short_description']) ?></p><?php endif; ?>

            <h2>Teknik Özellikler</h2>
            <table class="spec-table">
                <?php foreach ($specs as $label => $value): ?>
                    <?php if ($value !== null && $value !== ''): ?>
                        <tr><td><?= e($label) ?></td><td><?= e((string) $value) ?></td></tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </table>

            <?php if (!empty($features)): ?>
                <h2>Öne Çıkan Donanımlar</h2>
                <ul class="badge-list">
                    <?php foreach ($features as $feature): ?>
                        <li><?= e($feature['name']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($deliveryOptions)): ?>
                <h2>Teslimat Seçenekleri</h2>
                <ul class="badge-list">
                    <?php foreach ($deliveryOptions as $option): ?>
                        <li><?= e($option['label']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($vehicle['rental_terms_summary'])): ?>
                <h2>Kiralama Koşulları Özeti</h2>
                <p><?= nl2br(e($vehicle['rental_terms_summary'])) ?></p>
            <?php endif; ?>

            <?php if (!empty($vehicle['deposit_info'])): ?>
                <h2>Depozito</h2>
                <p><?= nl2br(e($vehicle['deposit_info'])) ?></p>
            <?php endif; ?>

            <?php if (!empty($vehicle['full_description'])): ?>
                <h2>Detaylı Açıklama</h2>
                <p><?= nl2br(e($vehicle['full_description'])) ?></p>
            <?php endif; ?>

            <p class="form-hint">Bu bilgiler genel bilgilendirme amaçlıdır; güncel müsaitlik ve kesin koşullar için lütfen teklif alın.</p>

            <?php $faqs = Faq::active(); if (!empty($faqs)): ?>
                <h2>Sık Sorulan Sorular</h2>
                <?php foreach (array_slice($faqs, 0, 4) as $faq): ?>
                    <details class="faq-item" data-faq-item>
                        <summary><?= e($faq['question']) ?></summary>
                        <p><?= e($faq['answer']) ?></p>
                    </details>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <aside>
            <div class="sidebar-card" id="talep-formu">
                <h2 style="margin-top:0;">Teklif Alın</h2>
                <p class="vehicle-card-price">
                    <?php if (!empty($vehicle['price_per_day'])): ?>
                        <strong><?= number_format((float) $vehicle['price_per_day'], 0, ',', '.') ?> TL</strong> / gün
                    <?php else: ?>
                        Güncel fiyat ve müsaitlik için teklif alın.
                    <?php endif; ?>
                </p>
                <?php $preselectedVehicle = $vehicle; require BASE_PATH . '/resources/views/frontend/partials/lead-form.php'; ?>
            </div>
        </aside>
    </div>

    <?php if (!empty($similarVehicles)): ?>
        <section>
            <div class="section-heading">
                <h2>Benzer Araçlar</h2>
            </div>
            <div class="card-grid">
                <?php foreach ($similarVehicles as $vehicle): ?>
                    <?php require BASE_PATH . '/resources/views/frontend/partials/vehicle-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
