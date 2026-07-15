<?php
// Nap cau hinh ket noi CSDL tu file connect.php
require 'connect.php';

$student = null;
// Lay thong tin sinh vien cu de fill vao Form sua doi
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Thuc hien cap nhat khi form duoc submit qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    try {
        // Su dung Prepared Statement de UPDATE du lieu sinh vien an toan
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $id]);
        
        // Dieu huong ve lai trang danh sach sau khi cap nhat thanh cong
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
    <title>Cập nhật sinh viên - Bài tập 06</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Cập Nhật Sinh Viên (Bài Tập 06)</h1>
            <p class="lead mb-0 text-white-50">Chỉnh sửa thông tin chi tiết sinh viên</p>
        </div>
    </header>
    <main class="container my-5" style="max-width: 600px;">
        <div class="card p-4">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($student): ?>
            <form method="post">
                <!-- Truong an giu ID sinh vien dung cho menh de WHERE cua cau lenh UPDATE -->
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
