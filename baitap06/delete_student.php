<?php
// Nap cau hinh database
require 'connect.php';

// Nhan ID qua GET de thuc hien xoa sinh vien
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

// Chuyen huong ve trang danh sach sau khi thuc hien xoa
header("Location: list_students.php");
exit;
?>
