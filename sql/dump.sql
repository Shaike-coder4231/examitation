CREATE DATABASE IF NOT EXISTS scooter_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE scooter_rental;

CREATE TABLE IF NOT EXISTS scooters (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(100) NOT NULL,
    status ENUM('available','busy','maintenance') NOT NULL DEFAULT 'available',
    price_per_minute DECIMAL(6,2) NOT NULL DEFAULT 5.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trips (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scooter_id INT UNSIGNED NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NULL,
    cost DECIMAL(8,2) NULL,
    CONSTRAINT fk_trips_scooter FOREIGN KEY (scooter_id)
        REFERENCES scooters (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO scooters (model, status, price_per_minute) VALUES
('Xiaomi Pro 2', 'available', 6.00),
('Ninebot Max G30', 'available', 7.50),
('Kugoo S3', 'maintenance', 4.00),
('Whoosh S1', 'busy', 5.50);

INSERT INTO trips (scooter_id, start_time, end_time, cost) VALUES
(1, '2026-12-20 10:00:00', '2026-12-20 10:25:00', 150.00),
(1, '2026-12-21 18:10:00', '2026-12-21 18:40:00', 180.00),
(2, '2026-12-22 09:05:00', '2026-12-22 09:20:00', 112.50),
(4, '2026-12-25 08:00:00', NULL, NULL);

-- СЛОЖНЫЙ ЗАПРОС (JOIN + GROUP BY + HAVING): сводка по самокатам
SELECT
    s.id,
    s.model,
    s.status,
    COUNT(t.id) AS trips_count,
    COALESCE(SUM(t.cost), 0) AS total_revenue,
    ROUND(AVG(t.cost), 2) AS avg_check,
    COALESCE(SUM(TIMESTAMPDIFF(MINUTE, t.start_time, t.end_time)), 0) AS total_minutes
FROM scooters s
LEFT JOIN trips t ON t.scooter_id = s.id AND t.end_time IS NOT NULL
GROUP BY s.id, s.model, s.status
HAVING COUNT(t.id) > 1
ORDER BY total_revenue DESC;