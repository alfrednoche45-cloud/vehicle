CREATE DATABASE IF NOT EXISTS `vehicle_rental_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vehicle_rental_db`;

CREATE TABLE IF NOT EXISTS `rentals` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `customer_name` VARCHAR(100) NOT NULL,
    `vehicle_plate` VARCHAR(20) NOT NULL,
    `rental_start` DATE NOT NULL,
    `return_date` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rentals` (`customer_name`, `vehicle_plate`, `rental_start`, `return_date`)
SELECT * FROM (
    SELECT 'Daniel Soriano' AS customer_name, 'NBC-4821' AS vehicle_plate, '2026-11-10' AS rental_start, '2026-11-14' AS return_date
    UNION ALL SELECT 'Liza Fernandez', 'KDA-9053', '2026-11-18', '2026-11-21'
    UNION ALL SELECT 'Paolo Navarro', 'MAB-3319', '2026-12-01', '2026-12-05'
) AS seed_rows
WHERE NOT EXISTS (SELECT 1 FROM `rentals` LIMIT 1);
