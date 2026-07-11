-- Cơ sở dữ liệu mẫu cho bài tập 12
CREATE DATABASE IF NOT EXISTS `web_lab3` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `web_lab3`;

-- Cấu trúc bảng lưu thông tin người dùng đăng ký
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
