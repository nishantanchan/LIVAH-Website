-- LIVAH website database. Import once in Hostinger → phpMyAdmin.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    last_login_at DATETIME NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id   INT UNSIGNED NULL,
    name        VARCHAR(120) NOT NULL,
    slug        VARCHAR(140) NOT NULL UNIQUE,
    description TEXT NULL,
    image       VARCHAR(255) NULL,
    sort_order  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_categories_parent (parent_id, is_active, sort_order),
    CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id) REFERENCES categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id    INT UNSIGNED NOT NULL,
    name           VARCHAR(180) NOT NULL,
    slug           VARCHAR(200) NOT NULL UNIQUE,
    sku            VARCHAR(60) NULL,
    summary        VARCHAR(300) NOT NULL DEFAULT '',
    description    TEXT NULL,
    specifications TEXT NULL COMMENT 'One "Key: Value" per line',
    min_quantity   INT UNSIGNED NOT NULL DEFAULT 1,
    is_featured    TINYINT(1) NOT NULL DEFAULT 0,
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    sort_order     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_products_category (category_id, is_active, sort_order),
    KEY idx_products_featured (is_featured, is_active),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_images (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    path       VARCHAR(255) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    KEY idx_images_product (product_id, sort_order),
    CONSTRAINT fk_images_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enquiries (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type         ENUM('order','custom','contact') NOT NULL,
    name         VARCHAR(120) NOT NULL,
    email        VARCHAR(190) NOT NULL,
    phone        VARCHAR(25) NOT NULL DEFAULT '',
    company      VARCHAR(150) NOT NULL DEFAULT '',
    project_type VARCHAR(60) NOT NULL DEFAULT '',
    message      TEXT NULL,
    status       ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
    ip           VARCHAR(45) NOT NULL DEFAULT '',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_enquiries_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enquiry_items (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    enquiry_id   INT UNSIGNED NOT NULL,
    product_id   INT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    sku          VARCHAR(60) NULL,
    quantity     INT UNSIGNED NOT NULL,
    CONSTRAINT fk_items_enquiry FOREIGN KEY (enquiry_id) REFERENCES enquiries (id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
    `key`   VARCHAR(60) PRIMARY KEY,
    `value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limits (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bucket     VARCHAR(30) NOT NULL,
    ip         VARCHAR(45) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_rate (bucket, ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Starting collections (editable in the admin panel)
INSERT IGNORE INTO categories (name, slug, sort_order, description) VALUES
('Banqueting & Meeting Rooms', 'banqueting-and-meeting-rooms', 1, 'Buffet displays, chafing dishes, staging, linen and meeting-room essentials for events of every size.'),
('Food & Beverage', 'food-and-beverage', 2, 'Tableware, glassware, bar tools and service equipment for restaurants, bars and in-room dining.'),
('Guest Room Products', 'guest-room-products', 3, 'Everything that makes a room feel considered — from trays and hangers to minibars and in-room collateral.'),
('Public Area', 'public-area', 4, 'Lobby and corridor essentials: stanchions, luggage trolleys, waste bins, umbrella stands and more.'),
('Pool Amenities', 'pool-amenities', 5, 'Loungers, towel stations, cabanas and poolside service items built for sun and water.'),
('Signage', 'signage', 6, 'Wayfinding, room numbers, door signs and branded displays in finishes that match your interiors.'),
('Spa & Fitness', 'spa-and-fitness', 7, 'Treatment-room accessories, locker-room amenities and fitness-centre essentials.'),
('Furniture, Fixtures & Equipment', 'furniture-fixtures-and-equipment', 8, 'Custom FF&E manufactured to specification for guest rooms, restaurants and public spaces.'),
('Bathroom Amenities', 'bathroom-amenities', 9, 'Bathroom sets, dispensers, toiletries and accessories in coordinated designs.'),
('Decorative Items', 'decorative-items', 10, 'Art, vases, sculptures and accent pieces that give a property its character.'),
('Eco-Friendly Products', 'eco-friendly-products', 11, 'Sustainable alternatives — refillable, recycled and plastic-free — without compromising on luxury.');

INSERT IGNORE INTO settings (`key`, `value`) VALUES
('contact_email', ''),
('notify_email', ''),
('contact_phone', ''),
('whatsapp_number', ''),
('contact_address', ''),
('hero_title', 'Hospitality products, thoughtfully sourced'),
('hero_subtitle', 'From guest rooms to banquet halls, LIVAH sources, customises and delivers the operating supplies and equipment that bring hotels, resorts and restaurants to life.'),
('hero_image', ''),
('instagram_url', ''),
('linkedin_url', '');
