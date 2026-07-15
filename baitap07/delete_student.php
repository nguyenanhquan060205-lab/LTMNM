<?php
// Nap cau hinh ket noi Database
require 'connect.php';

// Nhan ID va xoa sinh vien tuong ung tu CSDL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

// Chuyen huong ve trang danh sach sinh vien
header("Location: list_students.php");
exit;
?>
