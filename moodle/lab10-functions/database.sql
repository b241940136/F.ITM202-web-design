-- =====================================================
-- Лаб 9, 10 - Танилцуулга сайтын өгөгдлийн сан (Лаб 9-тэй ижил)
-- phpMyAdmin > Import хэсгээс оруулна.
-- =====================================================
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS intro_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE intro_site;

DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS profile;

-- Хувийн мэдээлэл (нэг мөр)
CREATE TABLE profile (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(150) NOT NULL,
    about TEXT,
    email VARCHAR(100),
    phone VARCHAR(30),
    address VARCHAR(150),
    github VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ур чадвар
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    level TINYINT NOT NULL DEFAULT 50,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Хийсэн ажил, төслүүд
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    link VARCHAR(255),
    year SMALLINT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Холбоо барих формоор ирсэн зурвас
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO profile (id, full_name, title, about, email, phone, address, github) VALUES
(1, 'Х.Дөлгөөн', 'Мэдээллийн технологийн оюутан',
 'Эрдэнэт цогцолбор их сургуулийн Мэдээллийн технологийн ангийн оюутан. Вэб хөгжүүлэлт, програмчлалд суралцаж байна.',
 'example@gmail.com', '99000000', 'Эрдэнэт хот, Орхон аймаг', 'https://github.com/b241940136');

INSERT INTO skills (name, level, sort_order) VALUES
('HTML / CSS', 90, 1),
('Bootstrap', 80, 2),
('JavaScript', 65, 3),
('PHP', 60, 4),
('MySQL', 65, 5),
('Java', 70, 6);

INSERT INTO projects (title, description, link, year) VALUES
('Танилцуулга вэб хуудас', 'HTML, CSS ашигласан 3 хуудастай танилцуулга сайт (Бие даалт 1).', '', 2026),
('Bootstrap сайт', 'Bootstrap 5 ашигласан responsive сайт (Бие даалт 2).', '', 2026),
('Java өгөгдлийн бүтэц', 'Жагсаалт, стек, мод, эрэмбэлэх алгоритмын лабууд.', '', 2026);
