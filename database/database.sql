
-- ============================================
-- DATABASE: MAISON EUROPE
-- Character set: utf8mb4
-- Collation: utf8mb4_unicode_ci
-- Compatible: MySQL / MariaDB
-- ============================================

CREATE DATABASE IF NOT EXISTS maison_europe
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE maison_europe;

SET NAMES utf8mb4;

-- ============================================
-- 1. USERS
-- ============================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    language CHAR(2) NOT NULL DEFAULT 'vi',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_status (role, status)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 2. CATEGORIES
-- ============================================

CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 3. CATEGORY TRANSLATIONS
-- ============================================

CREATE TABLE IF NOT EXISTS category_translations (
    category_id BIGINT UNSIGNED NOT NULL,
    language_code CHAR(2) NOT NULL,
    name VARCHAR(100) NOT NULL,

    PRIMARY KEY (category_id, language_code),

    CONSTRAINT fk_category_translation_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 4. MENU ITEMS
-- ============================================

CREATE TABLE IF NOT EXISTS menu_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(160) NOT NULL,
    description TEXT NULL,
    price DECIMAL(12,2) UNSIGNED NOT NULL,
    image_path VARCHAR(255) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_menu_category_available (
        category_id,
        is_available,
        sort_order
    ),

    CONSTRAINT fk_menu_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 5. MENU ITEM TRANSLATIONS
-- ============================================

CREATE TABLE IF NOT EXISTS menu_item_translations (
    menu_item_id BIGINT UNSIGNED NOT NULL,
    language_code CHAR(2) NOT NULL,
    name VARCHAR(160) NOT NULL,
    description TEXT NULL,

    PRIMARY KEY (menu_item_id, language_code),

    CONSTRAINT fk_menu_translation_item
        FOREIGN KEY (menu_item_id)
        REFERENCES menu_items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 6. RESERVATIONS
-- ============================================

CREATE TABLE IF NOT EXISTS reservations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NULL,
    guest_name VARCHAR(120) NOT NULL,
    guest_email VARCHAR(190) NOT NULL,
    guest_phone VARCHAR(30) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    party_size TINYINT UNSIGNED NOT NULL,
    occasion VARCHAR(120) NULL,
    notes VARCHAR(1000) NULL,

    status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY idx_reservations_datetime_status (
        reservation_date,
        reservation_time,
        status
    ),

    KEY idx_reservations_user_created (
        user_id,
        created_at
    ),

    KEY idx_reservations_email (guest_email),

    CONSTRAINT fk_reservation_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT chk_reservation_party_size
        CHECK (party_size BETWEEN 1 AND 12)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 7. LOGIN ATTEMPTS
-- ============================================

CREATE TABLE IF NOT EXISTS login_attempts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(190) NOT NULL,
    attempted_at DATETIME NOT NULL,

    PRIMARY KEY (id),

    KEY idx_login_attempt_email_time (
        email,
        attempted_at
    )
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 8. PASSWORD RESETS
-- ============================================

CREATE TABLE IF NOT EXISTS password_resets (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uq_password_reset_token_hash (token_hash),

    KEY idx_password_reset_user_expiry (
        user_id,
        expires_at
    ),

    CONSTRAINT fk_password_reset_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- 9. DEFAULT CATEGORIES
-- ============================================

INSERT IGNORE INTO categories (id, name, sort_order) VALUES
(1, 'Khai vị', 1),
(2, 'Món chính', 2),
(3, 'Tráng miệng', 3),
(4, 'Đồ uống', 4);


-- ============================================
-- 10. CATEGORY TRANSLATIONS
-- ============================================

INSERT IGNORE INTO category_translations
(category_id, language_code, name) VALUES
(1, 'en', 'Starters'),
(1, 'ja', '前菜'),
(2, 'en', 'Main courses'),
(2, 'ja', 'メイン料理'),
(3, 'en', 'Desserts'),
(3, 'ja', 'デザート'),
(4, 'en', 'Drinks'),
(4, 'ja', 'ドリンク');


-- ============================================
-- 11. DEFAULT MENU ITEMS
-- ============================================

INSERT IGNORE INTO menu_items
(id, category_id, name, description, price, is_featured, sort_order)
VALUES

(1, 1,
'Súp hành kiểu Pháp',
'Súp hành nấu chậm, bánh mì nướng và phô mai Gruyère.',
185000, 1, 1),

(2, 1,
'Burrata & cà chua gia truyền',
'Phô mai burrata tươi, cà chua chín mọng, húng quế và dầu ô liu.',
265000, 1, 2),

(3, 2,
'Bò bít tết thăn nội',
'Thăn bò áp chảo, khoai tây nghiền và sốt tiêu xanh.',
685000, 1, 1),

(4, 2,
'Cá hồi áp chảo',
'Cá hồi Na Uy, măng tây và sốt bơ chanh.',
495000, 0, 2),

(5, 2,
'Risotto nấm hoang dã',
'Gạo Arborio, nấm theo mùa, Parmigiano Reggiano.',
385000, 0, 3),

(6, 3,
'Crème brûlée vani',
'Kem trứng vani Madagascar với lớp đường caramel giòn.',
165000, 1, 1),

(7, 4,
'Limonade nhà làm',
'Chanh tươi, bạc hà và soda.',
95000, 0, 1);


-- ============================================
-- 12. MENU ITEM TRANSLATIONS
-- ============================================

INSERT IGNORE INTO menu_item_translations
(menu_item_id, language_code, name, description)
VALUES

(1, 'en',
'French onion soup',
'Slow-cooked onion soup, toasted bread and Gruyère cheese.'),

(1, 'ja',
'フレンチオニオンスープ',
'じっくり炒めた玉ねぎ、トースト、グリュイエールチーズ。'),

(2, 'en',
'Heirloom tomato & burrata',
'Fresh burrata, ripe tomatoes, basil and olive oil.'),

(2, 'ja',
'トマトとブッラータ',
'フレッシュブッラータ、完熟トマト、バジル、オリーブオイル。'),

(3, 'en',
'Beef tenderloin steak',
'Pan-seared tenderloin, mashed potatoes and green peppercorn sauce.'),

(3, 'ja',
'牛ヒレ肉のステーキ',
'牛ヒレ肉のソテー、マッシュポテト、グリーンペッパーソース。'),

(4, 'en',
'Pan-seared salmon',
'Norwegian salmon, asparagus and lemon butter sauce.'),

(4, 'ja',
'サーモンのソテー',
'ノルウェー産サーモン、アスパラガス、レモンバターソース。'),

(5, 'en',
'Wild mushroom risotto',
'Arborio rice, seasonal mushrooms and Parmigiano Reggiano.'),

(5, 'ja',
'きのこのリゾット',
'アルボリオ米、季節のきのこ、パルミジャーノ・レッジャーノ。'),

(6, 'en',
'Vanilla crème brûlée',
'Madagascar vanilla custard with a crisp caramel top.'),

(6, 'ja',
'バニラのクレームブリュレ',
'マダガスカル産バニラカスタードと香ばしいキャラメル。'),

(7, 'en',
'House-made lemonade',
'Fresh lemon, mint and sparkling water.'),

(7, 'ja',
'自家製レモネード',
'フレッシュレモン、ミント、ソーダ。');


-- ============================================
-- 13. ADMIN ACCOUNT
-- ============================================

-- Không tạo tài khoản admin mặc định.
-- Tạo tài khoản quản trị bằng PHP:
-- php database/create-admin.php


-- ============================================
-- COMPLETE
-- ============================================

SELECT 'MAISON EUROPE DATABASE CREATED SUCCESSFULLY' AS result;

SHOW TABLES;
