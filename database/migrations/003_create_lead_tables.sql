-- 003_create_lead_tables.sql
-- Musteri kiralama talepleri ve durum gecmisi.

CREATE TABLE IF NOT EXISTS leads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lead_number VARCHAR(20) NULL,
    vehicle_id INT UNSIGNED NULL,
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    return_date DATE NOT NULL,
    return_time TIME NOT NULL,
    pickup_location VARCHAR(150) NOT NULL,
    return_location VARCHAR(150) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NULL,
    note VARCHAR(500) NULL,
    kvkk_consent TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('new', 'contacted', 'quoted', 'reserved', 'completed', 'cancelled', 'unreachable') NOT NULL DEFAULT 'new',
    source VARCHAR(60) NOT NULL DEFAULT 'website',
    admin_notes TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    anonymized_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_leads_number (lead_number),
    KEY idx_leads_vehicle (vehicle_id),
    KEY idx_leads_status (status),
    KEY idx_leads_created (created_at),
    KEY idx_leads_ip (ip_address, created_at),
    CONSTRAINT fk_leads_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS lead_status_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lead_id INT UNSIGNED NOT NULL,
    status ENUM('new', 'contacted', 'quoted', 'reserved', 'completed', 'cancelled', 'unreachable') NOT NULL,
    note VARCHAR(500) NULL,
    changed_by BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_lead_status_history_lead (lead_id, created_at),
    CONSTRAINT fk_lsh_lead FOREIGN KEY (lead_id) REFERENCES leads (id) ON DELETE CASCADE,
    CONSTRAINT fk_lsh_admin FOREIGN KEY (changed_by) REFERENCES admins (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
