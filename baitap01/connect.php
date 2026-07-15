<?php
// Thiet lap chuoi va thong tin ket noi toi CSDL labdb su dung PDO
$dsn = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    // Thuc hien khoi tao doi tuong PDO de mo ket noi
    $conn = new PDO($dsn, $username, $password);
    
    // Thiet lap che do thong bao loi dang Exception de tien cho viec kiem soat loi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='color: green; font-size: 20px; font-weight: bold; text-align: center; margin-top: 50px;'>Ket noi thanh cong!</div>";
} catch (PDOException $e) {
    // Truong hop ket noi that bai, bat ngoai le va in ra thong bao loi
    echo "<div style='color: red; font-size: 20px; font-weight: bold; text-align: center; margin-top: 50px;'>Ket noi that bai: " . $e->getMessage() . "</div>";
}
?>
