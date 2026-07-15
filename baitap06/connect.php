<?php
// Cau hinh ket noi database labdb qua thu vien PDO
$dsn = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ket noi that bai: " . $e->getMessage());
}
?>
