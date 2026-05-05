-- AquaSense DZ — Migration V2: Extended Neighborhood Analysis Table
-- Run this AFTER the base database.sql if upgrading an existing installation

USE aquasense_dz;

-- Extend neighborhood_data with all analyst fields
ALTER TABLE neighborhood_data
    ADD COLUMN IF NOT EXISTS hood_type ENUM('new','old') DEFAULT 'new' AFTER neighborhood,
    ADD COLUMN IF NOT EXISTS population INT UNSIGNED DEFAULT 0 AFTER hood_type,
    ADD COLUMN IF NOT EXISTS reading_current DECIMAL(10,2) DEFAULT NULL AFTER population,
    ADD COLUMN IF NOT EXISTS reading_previous DECIMAL(10,2) DEFAULT NULL AFTER reading_current,
    ADD COLUMN IF NOT EXISTS reading_date1 DATE DEFAULT NULL AFTER reading_previous,
    ADD COLUMN IF NOT EXISTS reading_date2 DATE DEFAULT NULL AFTER reading_date1,
    ADD COLUMN IF NOT EXISTS demand DECIMAL(10,2) DEFAULT NULL AFTER reading_date2,
    ADD COLUMN IF NOT EXISTS distributed DECIMAL(10,2) DEFAULT NULL AFTER demand,
    ADD COLUMN IF NOT EXISTS input_quantity DECIMAL(10,2) DEFAULT NULL AFTER distributed,
    ADD COLUMN IF NOT EXISTS pipe_capacity DECIMAL(10,2) DEFAULT NULL AFTER input_quantity,
    ADD COLUMN IF NOT EXISTS is_connected TINYINT(1) DEFAULT 1 AFTER pipe_capacity,
    ADD COLUMN IF NOT EXISTS k_factor DECIMAL(4,2) DEFAULT 1.35 AFTER is_connected,
    ADD COLUMN IF NOT EXISTS water_quality ENUM('good','medium','polluted') DEFAULT 'good' AFTER k_factor,
    ADD COLUMN IF NOT EXISTS gps_coordinates VARCHAR(60) DEFAULT NULL AFTER water_quality;

-- Sustainability results table (stores analysis results per neighborhood)
CREATE TABLE IF NOT EXISTS sustainability_results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    neighborhood VARCHAR(100) NOT NULL,
    hood_type ENUM('new','old') DEFAULT 'new',
    sustainability_score DECIMAL(5,2) DEFAULT 0,
    sustainability_class ENUM('sustainable','semi','unsustainable') DEFAULT 'unsustainable',
    waste_index DECIMAL(6,2) DEFAULT NULL,
    coverage DECIMAL(6,3) DEFAULT NULL,
    pressure DECIMAL(5,2) DEFAULT NULL,
    flow_rate DECIMAL(6,2) DEFAULT NULL,
    deviation_rate DECIMAL(6,2) DEFAULT NULL,
    is_connected TINYINT(1) DEFAULT 1,
    water_quality ENUM('good','medium','polluted') DEFAULT 'good',
    analysis_data JSON DEFAULT NULL,
    computed_by INT UNSIGNED DEFAULT NULL,
    computed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_neighborhood (neighborhood),
    FOREIGN KEY (computed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fix otp_tokens table: support email column (migration from phone-based to email-based)
ALTER TABLE otp_tokens
    ADD COLUMN IF NOT EXISTS email VARCHAR(180) DEFAULT NULL AFTER id;
