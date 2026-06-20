-- ============================================================
-- Новые таблицы для ГаджетТриум
-- Выполнить в phpMyAdmin: выбрать БД gadgets-third → SQL → Вперёд
-- ============================================================

-- Промокоды
CREATE TABLE IF NOT EXISTS `promo_codes` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code`         VARCHAR(50)  NOT NULL UNIQUE,
    `discount_pct` TINYINT UNSIGNED NOT NULL DEFAULT 0,  -- скидка в %
    `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
    `used_count`   INT UNSIGNED NOT NULL DEFAULT 0,
    `max_uses`     INT UNSIGNED NOT NULL DEFAULT 100,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Тестовые промокоды
INSERT INTO `promo_codes` (`code`, `discount_pct`, `is_active`, `max_uses`) VALUES
('GADGET10', 10, 1, 1000),
('SALE20',   20, 1, 500),
('NEW15',    15, 1, 200);

-- Заказы
CREATE TABLE IF NOT EXISTS `orders` (
    `id`              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `user_id`         INT UNSIGNED    NOT NULL,
    `total_price`     DECIMAL(12,2)   NOT NULL,
    `discount_pct`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `promo_code`      VARCHAR(50)     DEFAULT NULL,
    `delivery_name`   VARCHAR(100)    NOT NULL,
    `delivery_phone`  VARCHAR(30)     NOT NULL,
    `delivery_address`VARCHAR(255)    NOT NULL,
    `delivery_comment`TEXT            DEFAULT NULL,
    `status`          ENUM('new','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'new',
    `created_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Позиции заказа
CREATE TABLE IF NOT EXISTS `order_items` (
    `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `order_id`     INT UNSIGNED  NOT NULL,
    `product_id`   INT           NOT NULL,
    `product_name` VARCHAR(255)  NOT NULL,
    `price`        DECIMAL(10,2) NOT NULL,
    `quantity`     SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Заявки на вакансии
CREATE TABLE IF NOT EXISTS `vacancy_requests` (
    `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`         VARCHAR(100)    NOT NULL,
    `phone`        VARCHAR(30)     NOT NULL,
    `vacancy`      VARCHAR(150)    DEFAULT NULL,
    `message`      TEXT            DEFAULT NULL,
    `status`       ENUM('new','viewed','invited','rejected') NOT NULL DEFAULT 'new',
    `created_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Просмотренные товары
CREATE TABLE IF NOT EXISTS `viewed_products` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`      INT UNSIGNED NOT NULL,
    `product_id`   INT          NOT NULL,
    `viewed_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_product` (`user_id`, `product_id`),
    KEY `user_id` (`user_id`),
    KEY `product_id` (`product_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- Комментарии к таблице viewed_products:
-- 1. Таблица отслеживает просмотренные товары пользователями
-- 2. Поле viewed_at автоматически обновляется при повторном просмотре
-- 3. Ограничение UNIQUE KEY `user_product` предотвращает дублирование
-- 4. Внешние ключи обеспечивают целостность данных
-- 5. Для очистки истории используется DELETE FROM viewed_products WHERE user_id = ?
-- ============================================================