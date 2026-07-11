<?php
// Cấu hình thông số kết nối cơ sở dữ liệu MySQL
$host = 'localhost';
$user = 'root';
$pass = ''; 
$db = 'web_lab3';

// 1. Tạo kết nối tới MySQL Server (dùng toán tử @ để bỏ qua cảnh báo hệ thống)
$conn = @new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối database: ' . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Tự động tạo Database nếu chưa tồn tại
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($db);

// 3. Tự động tạo bảng users nếu chưa tồn tại
$tableSql = "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($tableSql);
?>
