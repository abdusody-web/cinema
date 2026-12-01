-- قاعدة بيانات سينما كلية علوم
-- استوردي الملف ده من phpMyAdmin (Import) مرة واحدة

CREATE DATABASE IF NOT EXISTS cinema_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinema_db;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS movies;

-- جدول الأفلام (البوسترات في مجلد images)
CREATE TABLE movies (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(100) NOT NULL,
    genre    VARCHAR(50)  NOT NULL,
    showtime VARCHAR(20)  NOT NULL,
    price    INT          NOT NULL,
    poster   VARCHAR(100) NOT NULL,
    color1   VARCHAR(7)   NOT NULL,
    color2   VARCHAR(7)   NOT NULL,
    duration INT          NOT NULL DEFAULT 10
);

-- جدول المستخدمين (اليوزر العادي)
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- جدول الحجوزات
CREATE TABLE bookings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    movie_id      INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    seats         INT NOT NULL,
    show_date     DATE NOT NULL,
    booking_code  VARCHAR(20) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);

-- 6 أفلام معروضة حاليًا في سينمات مصر (نوفمبر 2026)
INSERT INTO movies (title, genre, showtime, price, poster, color1, color2) VALUES
('كريبتو', 'كوميدي', '6:30 م', 150, 'crypto.jpg', '#0f2027', '#2c5364'),
('ليلة باظت خالص', 'كوميدي', '9:00 م', 150, 'layla.jpg', '#f7971e', '#ffd200'),
('The Hunger Games: Sunrise on the Reaping', 'أكشن - خيال علمي', '7:00 م', 180, 'hunger.jpg', '#141e30', '#c31432'),
('Hexed', 'أنيميشن - فانتازيا', '4:00 م', 130, 'hexed.jpg', '#8e2de2', '#4a00e0'),
('Forgotten Island', 'أنيميشن - مغامرة', '5:30 م', 130, 'island.jpg', '#43cea2', '#185a9d'),
('Sophia', 'إثارة - غموض', '10:00 م', 160, 'sophia.jpg', '#0f0c29', '#9d50bb'),
('حدوتة', 'كوميدي', '8:00 م', 170, 'hadouta.jpg', '#f12711', '#f5af19');
