-- ============================================================
-- DagangIN - database SEMENTARA (cadangan)
-- Dibuat dari ERD Rafa dengan perbaikan. Pakai ini selama
-- dagangin.sql dari Rafa belum selesai. Aman diimpor berulang kali.
--
-- Akun contoh (hanya untuk pengembangan lokal):
--   username: admin   |   password: admin123
-- Password disimpan sebagai hash bcrypt (kompatibel dengan Laravel).
-- Semua data di bawah ini fiktif.
-- ============================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `dagangin`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dagangin`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `stock_history`, `sale_detail`, `sale`, `product`, `user`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- STRUKTUR TABEL ----------

CREATE TABLE `user` (
  `user_id`    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product` (
  `product_id`    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_code`  VARCHAR(50)  NOT NULL,
  `product_name`  VARCHAR(150) NOT NULL,
  `price`         DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `stock`         DECIMAL(15,3) NOT NULL DEFAULT 0.000,
  `minimum_stock` DECIMAL(15,3) NOT NULL DEFAULT 0.000,
  `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`    TIMESTAMP NULL DEFAULT NULL,
  `updated_at`    TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  UNIQUE KEY `uq_product_code` (`product_code`),
  CONSTRAINT `chk_product_price`         CHECK (`price` >= 0),
  CONSTRAINT `chk_product_stock`         CHECK (`stock` >= 0),
  CONSTRAINT `chk_product_minimum_stock` CHECK (`minimum_stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sale` (
  `sale_id`      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_num`  VARCHAR(30) NOT NULL,
  `user_id`      BIGINT UNSIGNED NOT NULL,
  `sale_date`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `created_at`   TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`sale_id`),
  UNIQUE KEY `uq_sale_invoice_num` (`invoice_num`),
  KEY `idx_sale_user_id` (`user_id`),
  KEY `idx_sale_date` (`sale_date`),
  CONSTRAINT `fk_sale_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_sale_total` CHECK (`total_amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sale_detail` (
  `sale_detail_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sale_id`        BIGINT UNSIGNED NOT NULL,
  `product_id`     BIGINT UNSIGNED NOT NULL,
  `product_name`   VARCHAR(150) NOT NULL,
  `quantity`       DECIMAL(15,3) NOT NULL,
  `unit_price`     DECIMAL(15,2) NOT NULL,
  `total`          DECIMAL(15,2) NOT NULL,
  PRIMARY KEY (`sale_detail_id`),
  KEY `idx_sale_detail_sale_id` (`sale_id`),
  KEY `idx_sale_detail_product_id` (`product_id`),
  CONSTRAINT `fk_sale_detail_sale` FOREIGN KEY (`sale_id`) REFERENCES `sale` (`sale_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sale_detail_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_sale_detail_quantity` CHECK (`quantity` > 0),
  CONSTRAINT `chk_sale_detail_price`    CHECK (`unit_price` >= 0),
  CONSTRAINT `chk_sale_detail_total`    CHECK (`total` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stock_history` (
  `stock_history_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id`       BIGINT UNSIGNED NOT NULL,
  `user_id`          BIGINT UNSIGNED NOT NULL,
  `sale_detail_id`   BIGINT UNSIGNED DEFAULT NULL,
  `movement_type`    ENUM('opening_stock','stock_in','adjustment','sale') NOT NULL,
  `quantity_before`  DECIMAL(15,3) NOT NULL,
  `quantity_change`  DECIMAL(15,3) NOT NULL,
  `quantity_after`   DECIMAL(15,3) NOT NULL,
  `notes`            VARCHAR(255) DEFAULT NULL,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`stock_history_id`),
  UNIQUE KEY `uq_stock_history_sale_detail` (`sale_detail_id`),
  KEY `idx_stock_history_product_id` (`product_id`),
  KEY `idx_stock_history_user_id` (`user_id`),
  KEY `idx_stock_history_created_at` (`created_at`),
  CONSTRAINT `fk_stock_history_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_history_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_history_sale_detail` FOREIGN KEY (`sale_detail_id`) REFERENCES `sale_detail` (`sale_detail_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_history_before` CHECK (`quantity_before` >= 0),
  CONSTRAINT `chk_history_after`   CHECK (`quantity_after` >= 0),
  CONSTRAINT `chk_history_balance` CHECK (`quantity_after` = `quantity_before` + `quantity_change`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- DATA CONTOH (fiktif) ----------

INSERT INTO `user` (`user_id`, `name`, `username`, `password`, `created_at`, `updated_at`) VALUES
  (1, 'Administrator', 'admin', '$2y$10$Gr5Lu4HIbf4GiwDeS0QZPugv4iW7GKabNJEUZP4vpeTkrXCElmXka', NOW(), NOW());

INSERT INTO `product` (`product_id`, `product_code`, `product_name`, `price`, `stock`, `minimum_stock`, `status`, `created_at`, `updated_at`) VALUES
  (1, 'BRG001', 'Beras Premium 5 kg', 68000.00, 29.000, 5.000, 'active', NOW(), NOW()),
  (2, 'BRG002', 'Minyak Goreng 1 L', 18000.00, 38.000, 10.000, 'active', NOW(), NOW()),
  (3, 'BRG003', 'Gula Pasir 1 kg', 16500.00, 23.000, 10.000, 'active', NOW(), NOW()),
  (4, 'BRG004', 'Telur Ayam (kg)', 28000.00, 13.500, 5.000, 'active', NOW(), NOW()),
  (5, 'BRG005', 'Mi Instan Goreng', 3500.00, 110.000, 24.000, 'active', NOW(), NOW()),
  (6, 'BRG006', 'Kopi Sachet', 1500.00, 180.000, 50.000, 'active', NOW(), NOW()),
  (7, 'BRG007', 'Teh Celup 25 pcs', 7500.00, 30.000, 10.000, 'active', NOW(), NOW()),
  (8, 'BRG008', 'Sabun Mandi', 4500.00, 38.000, 10.000, 'active', NOW(), NOW()),
  (9, 'BRG009', 'Detergen Bubuk 800 g', 21000.00, 18.000, 5.000, 'active', NOW(), NOW()),
  (10, 'BRG010', 'Air Mineral 600 ml', 3500.00, 5.000, 12.000, 'active', NOW(), NOW()),
  (11, 'BRG011', 'Garam Halus 250 g', 3000.00, 12.000, 5.000, 'inactive', NOW(), NOW());

INSERT INTO `sale` (`sale_id`, `invoice_num`, `user_id`, `sale_date`, `total_amount`, `created_at`) VALUES
  (1, 'INV-20261201-0001', 1, '2026-12-01 09:15:00', 139000.00, '2026-12-01 09:15:00'),
  (2, 'INV-20261201-0002', 1, '2026-12-01 14:40:00', 75000.00, '2026-12-01 14:40:00'),
  (3, 'INV-20261202-0001', 1, '2026-12-02 10:05:00', 49500.00, '2026-12-02 10:05:00');

INSERT INTO `sale_detail` (`sale_detail_id`, `sale_id`, `product_id`, `product_name`, `quantity`, `unit_price`, `total`) VALUES
  (1, 1, 1, 'Beras Premium 5 kg', 1.000, 68000.00, 68000.00),
  (2, 1, 2, 'Minyak Goreng 1 L', 2.000, 18000.00, 36000.00),
  (3, 1, 5, 'Mi Instan Goreng', 10.000, 3500.00, 35000.00),
  (4, 2, 3, 'Gula Pasir 1 kg', 2.000, 16500.00, 33000.00),
  (5, 2, 4, 'Telur Ayam (kg)', 1.500, 28000.00, 42000.00),
  (6, 3, 10, 'Air Mineral 600 ml', 3.000, 3500.00, 10500.00),
  (7, 3, 6, 'Kopi Sachet', 20.000, 1500.00, 30000.00),
  (8, 3, 8, 'Sabun Mandi', 2.000, 4500.00, 9000.00);

INSERT INTO `stock_history` (`stock_history_id`, `product_id`, `user_id`, `sale_detail_id`, `movement_type`, `quantity_before`, `quantity_change`, `quantity_after`, `notes`, `created_at`) VALUES
  (1, 1, 1, NULL, 'opening_stock', 0.000, 30.000, 30.000, 'Stok awal', '2026-11-30 08:00:00'),
  (2, 2, 1, NULL, 'opening_stock', 0.000, 40.000, 40.000, 'Stok awal', '2026-11-30 08:00:00'),
  (3, 3, 1, NULL, 'opening_stock', 0.000, 25.000, 25.000, 'Stok awal', '2026-11-30 08:00:00'),
  (4, 4, 1, NULL, 'opening_stock', 0.000, 15.000, 15.000, 'Stok awal', '2026-11-30 08:00:00'),
  (5, 5, 1, NULL, 'opening_stock', 0.000, 120.000, 120.000, 'Stok awal', '2026-11-30 08:00:00'),
  (6, 6, 1, NULL, 'opening_stock', 0.000, 200.000, 200.000, 'Stok awal', '2026-11-30 08:00:00'),
  (7, 7, 1, NULL, 'opening_stock', 0.000, 30.000, 30.000, 'Stok awal', '2026-11-30 08:00:00'),
  (8, 8, 1, NULL, 'opening_stock', 0.000, 40.000, 40.000, 'Stok awal', '2026-11-30 08:00:00'),
  (9, 9, 1, NULL, 'opening_stock', 0.000, 18.000, 18.000, 'Stok awal', '2026-11-30 08:00:00'),
  (10, 10, 1, NULL, 'opening_stock', 0.000, 8.000, 8.000, 'Stok awal', '2026-11-30 08:00:00'),
  (11, 11, 1, NULL, 'opening_stock', 0.000, 12.000, 12.000, 'Stok awal', '2026-11-30 08:00:00'),
  (12, 1, 1, 1, 'sale', 30.000, -1.000, 29.000, 'INV-20261201-0001', '2026-12-01 09:15:00'),
  (13, 2, 1, 2, 'sale', 40.000, -2.000, 38.000, 'INV-20261201-0001', '2026-12-01 09:15:00'),
  (14, 5, 1, 3, 'sale', 120.000, -10.000, 110.000, 'INV-20261201-0001', '2026-12-01 09:15:00'),
  (15, 3, 1, 4, 'sale', 25.000, -2.000, 23.000, 'INV-20261201-0002', '2026-12-01 14:40:00'),
  (16, 4, 1, 5, 'sale', 15.000, -1.500, 13.500, 'INV-20261201-0002', '2026-12-01 14:40:00'),
  (17, 10, 1, 6, 'sale', 8.000, -3.000, 5.000, 'INV-20261202-0001', '2026-12-02 10:05:00'),
  (18, 6, 1, 7, 'sale', 200.000, -20.000, 180.000, 'INV-20261202-0001', '2026-12-02 10:05:00'),
  (19, 8, 1, 8, 'sale', 40.000, -2.000, 38.000, 'INV-20261202-0001', '2026-12-02 10:05:00');
