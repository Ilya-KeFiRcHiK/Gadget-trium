
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)    NOT NULL,
    `email`      VARCHAR(150)    NOT NULL UNIQUE,
    `phone`      VARCHAR(20)     DEFAULT NULL,
    `password`   VARCHAR(255)    NOT NULL,
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feedback_requests` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(50)     NOT NULL,
    `phone`      VARCHAR(20)     NOT NULL,
    `message`    TEXT            DEFAULT NULL,
    `source`     VARCHAR(50)     DEFAULT NULL,
    `status`     ENUM('new','in_progress','done') NOT NULL DEFAULT 'new',
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `feedback_requests`
    ADD COLUMN IF NOT EXISTS `message` TEXT DEFAULT NULL AFTER `phone`,
    ADD COLUMN IF NOT EXISTS `source`  VARCHAR(50) DEFAULT NULL AFTER `message`;

CREATE TABLE IF NOT EXISTS `device_calculations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `device_type` VARCHAR(100) NOT NULL,
    `device_model` VARCHAR(200) NOT NULL,
    `memory_size` VARCHAR(50) DEFAULT NULL,
    `screen_condition` VARCHAR(100) DEFAULT NULL,
    `body_condition` VARCHAR(100) DEFAULT NULL,
    `repairs` VARCHAR(100) DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `estimated_price` DECIMAL(10, 2) DEFAULT NULL,
    `calculation_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('new', 'contacted', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `device_prices` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `device_brand` VARCHAR(100) NOT NULL,
    `device_model` VARCHAR(200) NOT NULL,
    `base_price` DECIMAL(10, 2) NOT NULL,
    `memory_multiplier` DECIMAL(5, 2) DEFAULT 1.0,
    `condition_multiplier` DECIMAL(5, 2) DEFAULT 1.0,
    `year_multiplier` DECIMAL(5, 2) DEFAULT 1.0,
    `is_active` BOOLEAN DEFAULT TRUE,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_device` (`device_brand`, `device_model`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `device_prices` (`device_brand`, `device_model`, `base_price`, `memory_multiplier`, `condition_multiplier`, `year_multiplier`) VALUES
('Apple', 'iPhone 13 Pro', 30000.00, 1.1, 0.8, 0.7),
('Apple', 'iPhone 14 Pro', 40000.00, 1.2, 0.85, 0.8),
('Apple', 'iPhone 15 Pro', 50000.00, 1.3, 0.9, 0.9),
('Samsung', 'Galaxy S23 Ultra', 35000.00, 1.15, 0.85, 0.75),
('Samsung', 'Galaxy S24 Ultra', 45000.00, 1.25, 0.9, 0.85),
('Xiaomi', 'Redmi Note 12', 15000.00, 1.05, 0.75, 0.6),
('Xiaomi', 'Redmi Note 13 Pro', 20000.00, 1.1, 0.8, 0.7),
('Huawei', 'P60 Pro', 25000.00, 1.1, 0.85, 0.65),
('Google', 'Pixel 8 Pro', 30000.00, 1.15, 0.9, 0.8),
('OnePlus', '11 Pro', 28000.00, 1.1, 0.85, 0.75);