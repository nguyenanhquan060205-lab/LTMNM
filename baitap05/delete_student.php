<?php
// Nap file cau hinh ket noi database
require 'connect.php';

// Lay ID tu phuong thuc GET de thuc hien xoa sinh vien
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Su dung Prepared Statement de bao mat khoi SQL Injection khi xoa
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

// Chuyen huong tro lai trang danh sach sau khi thuc hien xong
header("Location: list_students.php");
exit;
?>
