-- =====================================================
-- Лаб 13 - MySQL өгөгдлийн сантай ажиллах
-- Сэдэв: Хувийн танилцуулга сайтын өгөгдөл
-- XAMPP > phpMyAdmin > SQL цонхонд ажиллуулна.
-- =====================================================

-- 1. Өгөгдлийн сан үүсгэх
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS lab13_portfolio;
CREATE DATABASE lab13_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab13_portfolio;

-- 2. Хүснэгт үүсгэх
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category_id INT NOT NULL,
    level TINYINT NOT NULL CHECK (level BETWEEN 0 AND 100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Өгөгдөл оруулах (INSERT)
INSERT INTO categories (name) VALUES ('Frontend'), ('Backend'), ('Хэрэгсэл');

INSERT INTO skills (name, category_id, level) VALUES
('HTML', 1, 90),
('CSS', 1, 85),
('JavaScript', 1, 65),
('Bootstrap', 1, 80),
('PHP', 2, 60),
('MySQL', 2, 65),
('Java', 2, 70),
('Git', 3, 60),
('Figma', 3, 70);

INSERT INTO messages (name, email, message) VALUES
('Бат', 'bat@example.com', 'Сайн байна уу, сайт чинь гоё болжээ.'),
('Сараа', 'saraa@example.com', 'Хамтран төсөл хийх үү?');

-- 4. Өгөгдөл унших (SELECT)
SELECT * FROM skills;

SELECT name, level FROM skills WHERE level >= 70 ORDER BY level DESC;

SELECT * FROM skills WHERE name LIKE 'J%';

SELECT * FROM skills ORDER BY level DESC LIMIT 3;

-- 5. Хүснэгт холбох (JOIN)
SELECT s.name AS skill, c.name AS category, s.level
FROM skills s
INNER JOIN categories c ON c.id = s.category_id
ORDER BY c.name, s.level DESC;

-- 6. Бүлэглэх, нэгтгэх функц (GROUP BY)
SELECT c.name AS category, COUNT(*) AS skill_count, ROUND(AVG(s.level), 1) AS avg_level, MAX(s.level) AS max_level
FROM skills s
JOIN categories c ON c.id = s.category_id
GROUP BY c.name
HAVING COUNT(*) >= 2;

-- 7. Өгөгдөл засах (UPDATE)
UPDATE skills SET level = 70 WHERE name = 'JavaScript';

-- 8. Өгөгдөл устгах (DELETE)
DELETE FROM messages WHERE id = 1;

-- 9. Хүснэгтийн бүтэц өөрчлөх (ALTER)
ALTER TABLE skills ADD COLUMN years DECIMAL(3,1) DEFAULT 0 AFTER level;
UPDATE skills SET years = 1.5 WHERE category_id = 1;
UPDATE skills SET years = 1 WHERE category_id <> 1;

-- 10. View үүсгэх
CREATE VIEW top_skills AS
SELECT name, level FROM skills WHERE level >= 70;

SELECT * FROM top_skills;

-- Эцсийн үр дүн
SELECT * FROM skills;
SELECT * FROM messages;
