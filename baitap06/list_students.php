<?php
// Nap cau hinh database
require 'connect.php';

// Lay toan bo sinh vien tu database
$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên - Bài tập 06</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Danh Sách Sinh Viên (Bài Tập 06)</h1>
            <p class="lead mb-0 text-white-50">Tích hợp đầy đủ các tính năng Xem, Thêm, Sửa và Xóa</p>
        </div>
    </header>
    <main class="container my-5">
        <div class="row mb-3">
            <div class="col text-end">
                <a href="add_student.php" class="btn btn-primary">Thêm sinh viên mới</a>
            </div>
        </div>
        <div class="card p-4">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone'] ?: '-') ?></td>
                        <td class="text-center">
                            <!-- Link den trang sua doi thong tin sinh vien -->
                            <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-2">Sửa</a>
                            <!-- Link thuc hien lenh xoa kem javascript confirm -->
                            <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center mt-4">
                <a href="../index.php" class="btn btn-secondary">Quay lại Trang chính</a>
            </div>
        </div>
    </main>
</body>
</html>
