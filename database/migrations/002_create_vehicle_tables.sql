-- 002_create_vehicle_tables.sql
-- Arac filosu: kategoriler, markalar, araclar, gorseller, ozellik katalogu.

CREATE TABLE IF NOT EXISTS vehicle_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_vehicle_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS vehicle_brands (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_vehicle_brands_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- NOT: Plaka bilgisi bilincli olarak bu tabloda YOK (musteriye veya panelde gosterilmemesi gerekiyor).
-- Galeri/satis modu (hybrid/gallery) icin ileride kullanilacak alanlar simdiden
-- nullable olarak eklendi; rental modunda bu alanlar kullanilmaz/gosterilmez.
CREATE TABLE IF NOT EXISTS vehicles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    brand_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    model VARCHAR(100) NOT NULL,
    package VARCHAR(100) NULL,
    model_year SMALLINT UNSIGNED NULL,
    body_type VARCHAR(60) NULL,
    fuel_type VARCHAR(40) NULL,
    transmission VARCHAR(40) NULL,
    seats TINYINT UNSIGNED NULL,
    doors TINYINT UNSIGNED NULL,
    luggage_info VARCHAR(120) NULL,
    air_conditioning VARCHAR(120) NULL,
    daily_km_limit VARCHAR(60) NULL,
    min_driver_age TINYINT UNSIGNED NULL,
    min_license_years TINYINT UNSIGNED NULL,
    deposit_info TEXT NULL,
    short_description VARCHAR(300) NULL,
    full_description TEXT NULL,
    delivery_options JSON NULL,
    rental_terms_summary TEXT NULL,
    price_per_day DECIMAL(10,2) NULL,

    -- Galeri/hibrit mod icin ileride kullanilacak alanlar (rental modunda bos kalir)
    sale_price DECIMAL(12,2) NULL,
    mileage_km INT UNSIGNED NULL,
    damage_info TEXT NULL,
    paint_info TEXT NULL,
    changed_parts TEXT NULL,
    is_tradeable TINYINT(1) NULL,
    credit_eligible TINYINT(1) NULL,
    test_drive_available TINYINT(1) NULL,

    seo_title VARCHAR(160) NULL,
    seo_description VARCHAR(300) NULL,
    slug VARCHAR(180) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    publish_status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    operational_status ENUM('active', 'rented', 'maintenance', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    UNIQUE KEY uq_vehicles_slug (slug),
    KEY idx_vehicles_category (category_id),
    KEY idx_vehicles_brand (brand_id),
    KEY idx_vehicles_publish (publish_status, deleted_at),
    CONSTRAINT fk_vehicles_category FOREIGN KEY (category_id) REFERENCES vehicle_categories (id) ON DELETE SET NULL,
    CONSTRAINT fk_vehicles_brand FOREIGN KEY (brand_id) REFERENCES vehicle_brands (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS vehicle_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT UNSIGNED NOT NULL,
    type ENUM('photo', 'video') NOT NULL DEFAULT 'photo',
    file_path VARCHAR(255) NULL,
    video_url VARCHAR(500) NULL,
    video_source ENUM('upload', 'youtube', 'external') NULL,
    alt_text VARCHAR(180) NULL,
    is_cover TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_vehicle_images_vehicle (vehicle_id, sort_order),
    CONSTRAINT fk_vehicle_images_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Ozellik katalogu (Bluetooth, Geri gorus kamerasi, ...)
CREATE TABLE IF NOT EXISTS vehicle_features (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_vehicle_features_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Hangi aracta hangi ozellik var (pivot)
CREATE TABLE IF NOT EXISTS vehicle_feature_values (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT UNSIGNED NOT NULL,
    feature_id INT UNSIGNED NOT NULL,
    UNIQUE KEY uq_vehicle_feature (vehicle_id, feature_id),
    CONSTRAINT fk_vfv_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE CASCADE,
    CONSTRAINT fk_vfv_feature FOREIGN KEY (feature_id) REFERENCES vehicle_features (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
