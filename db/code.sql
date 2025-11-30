-- Создание базы данных
CREATE DATABASE IF NOT EXISTS dekko_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dekko_db;

-- Таблица пользователей
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    mail VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    isAdmin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица заявок
CREATE TABLE requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    furniture_type VARCHAR(100) NOT NULL,
    material VARCHAR(50) NOT NULL,
    comment TEXT,
    status INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Вставка админа
-- Логин: admin, Пароль: admin
INSERT INTO users (login, password, name, mail, phone, isAdmin) 
VALUES ('admin', 'admin', 'Администратор', 'admin@dekko.ru', '+79999999999', 1);

-- Вставка пользователя
-- Логин: user, Пароль: user
INSERT INTO users (login, password, name, mail, phone, isAdmin) 
VALUES ('user', 'user', 'Юзер', 'user@dekko.ru', '+79888888888', 0);