CREATE DATABASE IF NOT EXISTS kompanijaDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kompanijaDB;

CREATE TABLE IF NOT EXISTS companies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    company_email VARCHAR(255),
    company_address VARCHAR(255),
    company_phone VARCHAR(100),
    company_website VARCHAR(255),
    company_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
