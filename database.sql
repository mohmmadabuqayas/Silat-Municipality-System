CREATE DATABASE IF NOT EXISTS municipality_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE municipality_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    citizen_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    area VARCHAR(150),
    complaint_type VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255),
    status VARCHAR(50) DEFAULT 'قيد المراجعة',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
