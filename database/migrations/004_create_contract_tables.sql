-- 004_create_contract_tables.sql
-- Sozlesme ve belge yonetimi (varsayilan olarak yalnizca panelde gorunur).

CREATE TABLE IF NOT EXISTS contracts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    type ENUM(
        'rental_agreement',
        'delivery_report',
        'damage_report',
        'long_term_agreement',
        'corporate_agreement',
        'kvkk_notice',
        'explicit_consent',
        'cancellation_policy',
        'other'
    ) NOT NULL DEFAULT 'other',
    description TEXT NULL,
    version VARCHAR(20) NOT NULL DEFAULT '1.0',
    file_path VARCHAR(255) NULL,
    is_public TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    admin_note TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
