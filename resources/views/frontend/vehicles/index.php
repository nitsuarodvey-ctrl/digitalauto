<?php
/**
 * @var array<int, array<string, mixed>> $vehicles
 * @var array<int, array<string, mixed>> $categories
 * @var array<int, array<string, mixed>> $brands
 * @var array<string, mixed> $filters
 * @var int $page
 * @var int $totalPages
 * @var array<int, string> $bodyTypes
 * @var array<int, string> $fuelTypes
 * @var array<int, string> $transmissions
 */
?>
<div class="container">
    <div class="section-heading" style="margin-bottom:20px;">
        <h2>Araçlarımız</h2>
        <p>İhtiyacınıza uygun aracı filtreleyerek bulun</p>
    </div>

    <form method="get" action="<?= e(base_url('/araclarimiz')) ?>" class="filter-bar">
        <div class="filter-grid">
            <div>
                <label for="q">Ara</label>
                <input type="text" id="q" name="q" value="<?= e($filters['search']) ?>" placeholder="Marka, model...">
            </div>
            <div>
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">Tümü</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="brand_id">Marka</label>
                <select id="brand_id" name="brand_id">
                    <option value="">Tümü</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= (int) $brand['id'] ?>" <?= (int) $filters['brand_id'] === (int) $brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="transmission">Vites</label>
                <select id="transmission" name="transmission">
                    <option value="">Tümü</option>
                    <?php foreach ($transmissions as $type): ?>
                        <option value="<?= e($type) ?>" <?= $filters['transmission'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="fuel_type">Yakıt</label>
                <select id="fuel_type" name="fuel_type">
                    <option value="">Tümü</option>
                    <?php foreach ($fuelTypes as $type): ?>
                        <option value="<?= e($type) ?>" <?= $filters['fuel_type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="body_type">Kasa Tipi</label>
                <select id="body_type" name="body_type">
                    <option value="">Tümü</option>
                    <?php foreach ($bodyTypes as $type): ?>
                        <option value="<?= e($type) ?>" <?= $filters['body_type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="seats">Koltuk Sayısı</label>
                <input type="number" id="seats" name="seats" min="1" max="60" value="<?= (int) $filters['seats'] ?: '' ?>">
            </div>
            <div>
                <label for="sort">Sıralama</label>
                <select id="sort" name="sort">
                    <option value="">Önerilen</option>
                    <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>En Yeni</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Fiyat: Düşükten Yükseğe</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Fiyat: Yüksekten Düşüğe</option>
                </select>
            </div>
            <div>
                <label><input type="checkbox" name="featured" value="1" <?= $filters['featured_only'] ? 'checked' : '' ?>> Yalnızca öne çıkanlar</label>
            </div>
            <div>
                <button type="submit" class="btn btn-primary btn-block">Filtrele</button>
            </div>
        </div>
    </form>

    <?php if (empty($vehicles)): ?>
        <p class="empty-state">Filomuz güncellenmektedir. Güncel araç seçenekleri için bizimle iletişime geçebilirsiniz.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($vehicles as $vehicle): ?>
                <?php require BASE_PATH . '/resources/views/frontend/partials/vehicle-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination">
                <?php
                $queryBase = $filters;
                unset($queryBase['featured_only']);
                $queryBase['featured'] = $filters['featured_only'] ? '1' : '';
                ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $queryBase['sayfa'] = $i; ?>
                    <a class="<?= $i === $page ? 'is-active' : '' ?>" href="<?= e(base_url('/araclarimiz?' . http_build_query($queryBase))) ?>"><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
