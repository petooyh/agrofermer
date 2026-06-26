-- База данных сайта ООО "Агрофермер"
-- Импортировать через phpMyAdmin или mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS agrofermer CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agrofermer;

-- Таблица заявок с формы обратной связи
CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    message TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0
) ENGINE=InnoDB;

-- Таблица администраторов
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Дефолтный админ: login admin / пароль admin123
-- Хеш сгенерирован через password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (login, password_hash) VALUES
('admin', '$2b$10$73z2hqR33.1cKQ2/0aCoheX3uQBZCqXQivx/J/VC/gkSlGI68RSCK')
ON DUPLICATE KEY UPDATE login = login;
