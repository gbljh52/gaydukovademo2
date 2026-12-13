DROP DATABASE IF EXISTS alone_at_home;
CREATE DATABASE alone_at_home CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE alone_at_home;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    birth_date DATE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    camping_address VARCHAR(255) NOT NULL
);
