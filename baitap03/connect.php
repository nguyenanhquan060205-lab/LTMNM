<?php
// Thiet lap chuoi ket noi toi CSDL labdb qua PDO (khong in ra thong bao ket noi)
$dsn = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    // Khoi tao doi tuong PDO
    $conn = new PDO($dsn, $username, $password);
    
    // Thiet lap che do bao loi de dung khoi try-catch ben ngoai
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Ngung chuong trinh va in loi neu ket noi that bai
    die("Ket noi that bai: " . $e->getMessage());
}
?>
