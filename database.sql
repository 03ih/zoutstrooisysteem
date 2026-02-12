CREATE DATABASE IF NOT EXISTS shop_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS shop_db.product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL,
    duration_minutes INT UNSIGNED NOT NULL,
    frequency_below_minus4 INT UNSIGNED NOT NULL DEFAULT 3,
    frequency_minus4_to_minus1 INT UNSIGNED NOT NULL DEFAULT 2,
    frequency_minus1_to_1 INT UNSIGNED NOT NULL DEFAULT 1,
    frequency_above_1 INT UNSIGNED NOT NULL DEFAULT 1
);

INSERT INTO shop_db.product (
    name,
    location,
    duration_minutes,
    frequency_below_minus4,
    frequency_minus4_to_minus1,
    frequency_minus1_to_1,
    frequency_above_1
)
VALUES
('Lemmerweg', 'Sneek Zuid', 25, 3, 2, 1, 1),
('Stationsstraat', 'Centrum Sneek', 15, 3, 2, 1, 1),
('Rondweg Noord', 'Noordring Sneek', 30, 3, 2, 1, 1);
