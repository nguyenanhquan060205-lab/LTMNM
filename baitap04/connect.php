<?php
// Cau hinh thong tin ket noi CSDL labdb qua thu vien PDO
$dsn = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    // Khoi tao doi tuong PDO ket noi database
    $conn = new PDO($dsn, $username, $password);
    
    // Thiet lap thuoc tinh nem ra Exception khi xay ra loi SQL
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Dung chuong trinh va in ra thong bao neu ket noi that bai
    die("Ket noi that bai: " . $e->getMessage());
}
?>
