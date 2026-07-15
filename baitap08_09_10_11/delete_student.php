<?php
// Nap file cau hinh database tu connect.php
require 'connect.php';

// Lay ID sinh vien tu method GET de thuc hien lenh xoa
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Dung Prepared Statement de tranh SQL Injection khi xoa (Bai tap 10)
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Ghi nhan hoac bo qua loi CSDL neu co
    }
}

// Chuyen huong ve lai trang danh sach sau khi thuc hien xoa
header("Location: list_students.php");
exit;
?>
