-- =====================================================================
-- AUREVIA — Migration 001
-- 1) Karşılaştırma için araç teknik özellikleri
-- 2) Online rezervasyon için `rentals` tablosunun genişletilmesi
-- Mevcut veritabanında bir kez çalıştırın (phpMyAdmin > SQL sekmesi).
-- =====================================================================

SET NAMES utf8mb4;

-- ---------- 1) Araç özellikleri ----------
ALTER TABLE `cars`
  ADD COLUMN `model_year`   smallint     NULL AFTER `gear_type`,
  ADD COLUMN `body_type`    varchar(30)  NULL AFTER `model_year`,
  ADD COLUMN `seats`        tinyint      NULL AFTER `body_type`,
  ADD COLUMN `horsepower`   smallint     NULL AFTER `seats`,
  ADD COLUMN `consumption`  decimal(4,1) NULL COMMENT 'L/100 km' AFTER `horsepower`,
  ADD COLUMN `luggage_l`    smallint     NULL COMMENT 'Bagaj hacmi (litre)' AFTER `consumption`;

UPDATE `cars` SET `model_year` = 2024, `body_type` = 'Sedan',     `seats` = 5, `horsepower` = 184, `consumption` = 6.4, `luggage_l` = 480 WHERE `id` = 1;
UPDATE `cars` SET `model_year` = 2024, `body_type` = 'Sedan',     `seats` = 5, `horsepower` = 163, `consumption` = 5.1, `luggage_l` = 455 WHERE `id` = 2;
UPDATE `cars` SET `model_year` = 2023, `body_type` = 'Crossover', `seats` = 5, `horsepower` = 130, `consumption` = 4.6, `luggage_l` = 440 WHERE `id` = 3;
UPDATE `cars` SET `model_year` = 2023, `body_type` = 'Hatchback', `seats` = 5, `horsepower` = 90,  `consumption` = 5.3, `luggage_l` = 391 WHERE `id` = 4;

-- ---------- 2) Rezervasyon alanları ----------
ALTER TABLE `rentals`
  ADD COLUMN `reservation_code` varchar(12)   NULL AFTER `car_id`,
  ADD COLUMN `renter_phone`     varchar(30)   NULL AFTER `renter_name`,
  ADD COLUMN `renter_email`     varchar(120)  NULL AFTER `renter_phone`,
  ADD COLUMN `pickup_location`  varchar(60)   NULL AFTER `end_date`,
  ADD COLUMN `extras`           varchar(255)  NULL AFTER `pickup_location`,
  ADD COLUMN `total_price`      decimal(10,2) NULL AFTER `extras`,
  ADD COLUMN `note`             text          NULL AFTER `total_price`,
  ADD COLUMN `created_at`       timestamp     NOT NULL DEFAULT current_timestamp(),
  MODIFY COLUMN `status` enum('pending','active','completed','cancelled') NOT NULL DEFAULT 'pending',
  ADD UNIQUE KEY `reservation_code` (`reservation_code`),
  ADD KEY `car_dates` (`car_id`, `start_date`, `end_date`);
