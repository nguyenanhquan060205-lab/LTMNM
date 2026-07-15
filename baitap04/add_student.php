<?php
// Nap file cau hinh ket noi CSDL tu connect.php
require 'connect.php';

$message = '';
// Xu ly form khi nguoi dung submit qua phuong thuc POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    try {
        // Su dung Prepared Statement de bao mat khi chen du lieu sinh vien moi
        $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $phone]);
        $message = "Thêm thành công!";
    } catch (PDOException $e) {
        // Hien thi thong bao neu gap loi truy van database
        $message = "Lỗi: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên - Bài tập 04</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Thêm Sinh Viên (Bài Tập 04)</h1>
            <p class="lead mb-0 text-white-50">Nhập dữ liệu vào form và gửi lưu vào CSDL</p>
        </div>
    </header>
    <main class="container my-5" style="max-width: 600px;">
        <div class="card p-4">
            <?php if ($message): ?>
                <div class="alert alert-info"><?= $message ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label>Họ tên:</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label>SĐT:</label>
                    <input type="text" class="form-control" name="phone">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="list_students.php" class="btn btn-secondary">Quay lại danh sách</a>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
