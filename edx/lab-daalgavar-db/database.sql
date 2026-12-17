-- =====================================================
-- Лабораторийн даалгавар
-- Сонгосон сэдвийн дагуу өгөгдлийн сан, хүснэгт үүсгэж
-- 10 мөр өгөгдөл оруулах.
-- Сэдэв: Хувийн танилцуулга - ур чадварууд
-- =====================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

DROP TABLE IF EXISTS skills;

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category VARCHAR(30) NOT NULL,
    level TINYINT NOT NULL,
    years DECIMAL(3,1) NOT NULL DEFAULT 0,
    description VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO skills (name, category, level, years, description) VALUES
('HTML', 'Frontend', 90, 2.0, 'Хуудасны бүтэц, семантик таг'),
('CSS', 'Frontend', 85, 2.0, 'Flexbox, Grid, responsive загвар'),
('JavaScript', 'Frontend', 65, 1.5, 'DOM, event, fetch'),
('jQuery', 'Frontend', 60, 1.0, 'Селектор, анимаци'),
('Bootstrap', 'Frontend', 80, 1.0, 'Grid систем, компонент'),
('PHP', 'Backend', 60, 1.0, 'Форм, session, cookie'),
('MySQL', 'Backend', 65, 1.0, 'SQL query, хүснэгт холбох'),
('Java', 'Backend', 70, 1.5, 'ООП, өгөгдлийн бүтэц'),
('Git', 'Хэрэгсэл', 60, 1.0, 'Commit, branch, GitHub'),
('Figma', 'Хэрэгсэл', 70, 1.0, 'UI дизайн, прототип');

SELECT * FROM skills;
