CREATE DATABASE IF NOT EXISTS mama_njeri_db;
USE mama_njeri_db;

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    reservation_date DATE NOT NULL,
    guests INT NOT NULL,
    preferred_meal VARCHAR(100),
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);