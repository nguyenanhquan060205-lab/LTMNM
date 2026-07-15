<?php
// Nap file connect de giao tiep voi CSDL
require 'connect.php';

$student = null;
// Lay thong tin sinh vien can sua de fill san vao Form
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Xu ly khi gui yeu cau sua thong tin qua phuong thuc POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    try {
        // Dung Prepared Statement de cap nhat du lieu
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $id]);
        
        // Quay ve trang danh sach sinh vien
        header("Location: list_students.php");
        exit;
    } catch (PDOException $e) {
        $error = "Lỗi cập nhật: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sinh viên - Bài tập 07</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Cập Nhật Sinh Viên (Bài Tập 07)</h1>
            <p class="lead mb-0 text-white-50">Sửa thông tin sinh viên</p>
        </div>
    </header>
    <main class="container my-5" style="max-width: 600px;">
        <div class="card p-4">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($student): ?>
            <form method="post">
                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                <div class="mb-3">
                    <label>Họ tên:</label>
                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>SĐT:</label>
                    <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="list_students.php" class="btn btn-secondary">Quay lại danh sách</a>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
            <?php else: ?>
                <div class="alert alert-warning text-center">Không tìm thấy sinh viên!</div>
                <div class="text-center">
                    <a href="list_students.php" class="btn btn-primary">Quay lại danh sách</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
