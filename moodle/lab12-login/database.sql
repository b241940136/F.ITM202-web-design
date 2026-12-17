-- =====================================================
-- Лаб 12 - Нэвтрэлтийн систем
-- phpMyAdmin > Import хэсгээс оруулна.
--
-- Туршилтын хэрэглэгчид:
--   admin    / admin123
--   dulguun  / dulguun123
-- (Нууц үгийг password_hash() функцээр хэшилж хадгалсан.)
-- =====================================================
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS lab12_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab12_auth;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    last_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$B6YIYzC7km8RAnPrxT8oROobfqV2WjLvP.9mleiiDsStp/SP48h1y', 'Сайтын админ', 'admin@example.com', 'admin'),
('dulguun', '$2y$10$WqwFML6i7HzpZjRSPiLmzOzGcMu.2hkcJXd90gFaKw/TgFI32Pzoy', 'Х.Дөлгөөн', 'example@gmail.com', 'user');
