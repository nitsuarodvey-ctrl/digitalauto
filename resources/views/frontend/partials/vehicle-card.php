<?php
use App\Models\VehicleImage;
use App\Services\ImageUploadService;

/** @var array<string, mixed> $vehicle */
$cover = VehicleImage::coverForVehicle((int) $vehicle['id']);
$coverUrl = $cover ? ImageUploadService::url($cover['file_path'], 'medium') : asset('images/vehicle-placeholder.svg');
?>
<article class="vehicle-card">
    <a class="vehicle-card-media" href="<?= e(base_url('/araclarimiz/' . $vehicle['slug'])) ?>">
        <img src="<?= e($coverUrl) ?>" alt="<?= e($cover['alt_text'] ?? $vehicle['title']) ?>" loading="lazy" width="400" height="260">
        <?php if (!empty($vehicle['is_featured'])): ?><span class="vehicle-card-badge">Öne Çıkan</span><?php endif; ?>
    </a>
    <div class="vehicle-card-body">
        <h3><a href="<?= e(base_url('/araclarimiz/' . $vehicle['slug'])) ?>"><?= e($vehicle['title']) ?></a></h3>
        <p class="vehicle-card-meta"><?= e($vehicle['brand_name'] ?? '') ?> <?= e($vehicle['model']) ?></p>
        <ul class="vehicle-card-specs">
            <?php if (!empty($vehicle['fuel_type'])): ?><li><?= e($vehicle['fuel_type']) ?></li><?php endif; ?>
            <?php if (!empty($vehicle['transmission'])): ?><li><?= e($vehicle['transmission']) ?></li><?php endif; ?>
            <?php if (!empty($vehicle['seats'])): ?><li><?= (int) $vehicle['seats'] ?> Koltuk</li><?php endif; ?>
        </ul>
        <p class="vehicle-card-price">
            <?php if (!empty($vehicle['price_per_day'])): ?>
                <strong><?= number_format((float) $vehicle['price_per_day'], 0, ',', '.') ?> TL</strong> / gün
            <?php else: ?>
                Güncel fiyat ve müsaitlik için teklif alın.
            <?php endif; ?>
        </p>
        <div class="vehicle-card-actions">
            <a class="btn btn-outline" href="<?= e(base_url('/araclarimiz/' . $vehicle['slug'])) ?>">Detayları Gör</a>
            <a class="btn btn-primary" href="<?= e(base_url('/araclarimiz/' . $vehicle['slug'] . '#talep-formu')) ?>">Teklif Al</a>
        </div>
    </div>
</article>
