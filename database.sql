-- ============================================================
-- AquaSense DZ — Complete Database Schema (Clean Install)
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS aquasense_dz
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE aquasense_dz;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS sustainability_results;
DROP TABLE IF EXISTS neighborhood_data;
DROP TABLE IF EXISTS suggestions;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS otp_tokens;
DROP TABLE IF EXISTS user_sessions;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(180) DEFAULT NULL,
    phone         VARCHAR(20)  DEFAULT NULL,
    password_hash VARCHAR(255) DEFAULT NULL,
    role          ENUM('citizen','employee','analyst','director','admin') NOT NULL DEFAULT 'citizen',
    neighborhood  VARCHAR(100) DEFAULT NULL,
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,
    avatar_initial VARCHAR(4)  DEFAULT NULL,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    last_login    DATETIME     DEFAULT NULL,
    UNIQUE KEY uk_email (email),
    UNIQUE KEY uk_phone (phone),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reports (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    problem_type VARCHAR(100) NOT NULL,
    neighborhood VARCHAR(100) NOT NULL,
    description  TEXT         NOT NULL,
    status       ENUM('new','progress','done','deferred') NOT NULL DEFAULT 'new',
    photo_path   VARCHAR(255) DEFAULT NULL,
    assigned_to  INT UNSIGNED DEFAULT NULL,
    rating       TINYINT UNSIGNED DEFAULT 0,
    deferred_reason TEXT      DEFAULT NULL,
    notes        TEXT         DEFAULT NULL,
    gps_lat      DECIMAL(10,7) DEFAULT NULL,
    gps_lng      DECIMAL(10,7) DEFAULT NULL,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status       (status),
    INDEX idx_neighborhood (neighborhood),
    INDEX idx_user         (user_id),
    INDEX idx_created      (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_ar     VARCHAR(255) NOT NULL,
    title_fr     VARCHAR(255) DEFAULT NULL,
    title_en     VARCHAR(255) DEFAULT NULL,
    message_ar   TEXT         NOT NULL,
    message_fr   TEXT         DEFAULT NULL,
    message_en   TEXT         DEFAULT NULL,
    type         ENUM('maintenance','info','alert','emergency') DEFAULT 'info',
    neighborhoods JSON        DEFAULT NULL,
    created_by   INT UNSIGNED DEFAULT NULL,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE neighborhood_data (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    neighborhood      VARCHAR(100) NOT NULL,
    hood_type         ENUM('new','old') DEFAULT 'new',
    population        INT UNSIGNED DEFAULT 0,
    reading_current   DECIMAL(10,2) DEFAULT NULL,
    reading_previous  DECIMAL(10,2) DEFAULT NULL,
    reading_date1     DATE          DEFAULT NULL,
    reading_date2     DATE          DEFAULT NULL,
    demand            DECIMAL(10,2) DEFAULT NULL,
    distributed       DECIMAL(10,2) DEFAULT NULL,
    input_quantity    DECIMAL(10,2) DEFAULT NULL,
    pressure          DECIMAL(5,2)  DEFAULT NULL,
    flow_rate         DECIMAL(6,2)  DEFAULT NULL,
    pipe_capacity     DECIMAL(6,2)  DEFAULT NULL,
    is_connected      TINYINT(1)    DEFAULT 1,
    k_factor          DECIMAL(4,2)  DEFAULT 1.35,
    water_quality     ENUM('good','medium','polluted') DEFAULT 'good',
    gps_coordinates   VARCHAR(60)   DEFAULT NULL,
    ph                DECIMAL(4,2)  DEFAULT NULL,
    turbidity         DECIMAL(5,2)  DEFAULT NULL,
    chlorine          DECIMAL(4,2)  DEFAULT NULL,
    notes             TEXT          DEFAULT NULL,
    sample_date       DATE          DEFAULT NULL,
    recorded_by       INT UNSIGNED  DEFAULT NULL,
    created_at        TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_neighborhood (neighborhood),
    INDEX idx_date         (sample_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sustainability_results (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    neighborhood         VARCHAR(100) NOT NULL,
    hood_type            ENUM('new','old') DEFAULT 'new',
    sustainability_score DECIMAL(5,2) DEFAULT 0,
    sustainability_class ENUM('sustainable','semi','unsustainable') DEFAULT 'unsustainable',
    waste_index          DECIMAL(6,2) DEFAULT NULL,
    coverage             DECIMAL(6,3) DEFAULT NULL,
    pressure             DECIMAL(5,2) DEFAULT NULL,
    flow_rate            DECIMAL(6,2) DEFAULT NULL,
    deviation_rate       DECIMAL(6,2) DEFAULT NULL,
    is_connected         TINYINT(1)   DEFAULT 1,
    water_quality        ENUM('good','medium','polluted') DEFAULT 'good',
    analysis_data        TEXT         DEFAULT NULL,
    computed_by          INT UNSIGNED DEFAULT NULL,
    computed_at          TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_neighborhood (neighborhood),
    FOREIGN KEY (computed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE suggestions (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    content    TEXT         NOT NULL,
    category   VARCHAR(60)  DEFAULT NULL,
    status     ENUM('pending','reviewed','implemented') DEFAULT 'pending',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE otp_tokens (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(180) DEFAULT NULL,
    phone      VARCHAR(20)  DEFAULT NULL,
    token      VARCHAR(6)   NOT NULL,
    used       TINYINT(1)   DEFAULT 0,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME     NOT NULL,
    INDEX idx_email_token (email, token),
    INDEX idx_phone_token (phone, token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_sessions (
    id         VARCHAR(64)  PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    ip_address VARCHAR(45)  DEFAULT NULL,
    user_agent VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME     NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================
-- Staff accounts are created on first login via the app (one per role).
-- Only citizen test account seeded:
INSERT INTO users (full_name, email, phone, password_hash, role, neighborhood) VALUES
('Mohamed Citoyen', NULL, '0555000000', NULL, 'citizen', 'Hai es salam');

INSERT INTO reports (user_id, problem_type, neighborhood, description, status, rating, created_at) VALUES
(5, 'تسرب مياه الشرب',                'Hai es salam',    'تسرب كبير في الشارع الرئيسي أمام المدرسة',   'progress', 0, '2026-04-25 09:00:00'),
(5, 'انسداد قنوات الصرف الصحي',       'Hai en nasr',     'رائحة كريهة وتدفق ماء أسود في الشارع',       'done',     4, '2026-04-20 10:30:00'),
(5, 'مياه ملوثة أو غير صالحة للشرب', 'Hai el istiklal', 'المياه ذات لون أصفر ورائحة غريبة',           'new',      0, '2026-05-01 07:00:00'),
(5, 'انقطاع المياه',                  'Hai el amel',     'انقطاع كلي للمياه منذ 3 أيام',               'deferred', 0, '2026-04-18 14:00:00'),
(5, 'تلف أنبوب رئيسي',               'Hai el fedjer',   'انفجار أنبوب رئيسي وتدفق المياه للشارع',     'progress', 0, '2026-04-29 11:00:00'),
(5, 'ضغط منخفض جداً',                'Hai el izdihar',  'لا يصل الماء للطابق الثالث أبداً',           'done',     5, '2026-04-15 08:00:00'),
(5, 'النفايات',                       'Hai dalia',       'تراكم النفايات أمام المدخل الرئيسي',         'new',      0, '2026-05-01 12:00:00'),
(5, 'عطل في الضخ',                   'Hai remaiche',    'المضخة تعمل بصوت غير طبيعي وتوقفت',         'progress', 0, '2026-04-27 15:00:00'),
(5, 'الإنارة العمومية',               'Hai la gare',     'انطفاء معظم أعمدة الإنارة في الشارع',       'new',      0, '2026-04-30 20:00:00'),
(5, 'الصرف الصحي',                   'Hai sidi barkat', 'فيضان من قناة الصرف الصحي أمام المسجد',     'done',     3, '2026-04-10 08:00:00');

INSERT INTO notifications (title_ar, title_fr, message_ar, message_fr, type, neighborhoods, created_by) VALUES
('انقطاع مياه — صيانة', 'Coupure eau — Maintenance',
 'انقطاع مياه بسبب أشغال الصيانة يوم الخميس من 8ص إلى 4م',
 'Coupure eau pour travaux jeudi de 8h a 16h',
 'maintenance', '["Hai es salam","Hai en nasr"]', 1),
('استئناف الضخ', 'Reprise de la pompe',
 'تم استئناف ضخ المياه بعد انتهاء أشغال الأنبوب الرئيسي',
 'La pompe a repris apres les travaux',
 'info', '["Hai el istiklal","Hai el amel"]', 1);

INSERT INTO neighborhood_data
    (neighborhood, hood_type, population, reading_current, reading_previous,
     reading_date1, reading_date2, demand, distributed, input_quantity,
     pressure, flow_rate, pipe_capacity, is_connected, k_factor, water_quality, sample_date, recorded_by)
VALUES
('Hai es salam',    'new', 5200, 12450.5, 11200.0, '2026-04-01', '2026-05-01', 832,  790,  900,  3.5, 820,  1000, 1, 1.35, 'good',    '2026-05-01', 4),
('Hai en nasr',     'old', 3800, 9800.0,  8900.0,  '2026-04-01', '2026-05-01', 608,  550,  700,  2.8, 570,  800,  1, 1.35, 'medium',  '2026-05-01', 4),
('Hai el istiklal', 'old', 2900, 7200.0,  6600.0,  '2026-04-01', '2026-05-01', 464,  350,  500,  1.8, 360,  600,  1, 1.35, 'polluted','2026-04-30', 4),
('Hai el amel',     'new', 6100, 14800.0, 13400.0, '2026-04-01', '2026-05-01', 976,  960,  1050, 4.0, 950,  1200, 1, 1.35, 'good',    '2026-04-30', 4);

INSERT INTO suggestions (user_id, content, category, status) VALUES
(5, 'نقترح وضع حاويات إضافية للنفايات في مدخل الحي', 'نظافة', 'pending'),
(5, 'ضرورة تركيب منظمات ضغط في الشبكة القديمة',      'مياه',  'reviewed');
