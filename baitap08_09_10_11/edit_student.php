<?php
// Nap cau hinh ket noi CSDL tu connect.php
require 'connect.php';

$error = '';
$success = '';
$student = null;

// Lay thong tin sinh vien cu de dien san vao Form
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Dung Prepared Statement lay thong tin sinh vien cu de tranh SQL Injection (Bai tap 10)
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$student) {
            $error = 'Không tìm thấy sinh viên có ID này.';
        }
    } catch (PDOException $e) {
        $error = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
    }
} else {
    // Neu khong co tham so id, quay tro ve list
    header("Location: list_students.php");
    exit;
}

// Xu ly khi gui yeu cau form submit sua thong tin qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    // Nhan ngay sinh tu Form gui len (Bai tap 08)
    $birthday = isset($_POST['birthday']) ? trim($_POST['birthday']) : '';

    if (empty($name) || empty($email)) {
        $error = 'Họ tên và Email không được để trống.';
    } else {
        try {
            // Dung Prepared Statement de cap nhat du lieu an toan khoi SQL Injection (Bai tap 10)
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ?, birthday = ? WHERE id = ?");
            $stmt->execute([
                $name,
                $email,
                $phone === '' ? null : $phone,
                $birthday === '' ? null : $birthday, // Cap nhat thong tin ngay sinh (Bai tap 08)
                $id
            ]);
            $success = 'Cập nhật thông tin sinh viên thành công!';
            
            // Re-fetch de lay du lieu moi nhat cho form
            $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
            $stmt->execute([$id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Bat loi email trung voi sinh vien khac (rang buoc UNIQUE)
            if ($e->getCode() == '23000') {
                $error = 'Email này đã tồn tại trên hệ thống. Vui lòng chọn email khác.';
            } else {
                $error = 'Lỗi cập nhật dữ liệu: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật sinh viên</title>
    <!-- Giao dien Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- Header tieu de trang -->
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Cập Nhật Thông Tin</h1>
            <p class="lead mb-0 text-white-50">Sửa thông tin chi tiết của sinh viên và lưu thay đổi</p>
        </div>
    </header>

    <main class="container mb-5" style="max-width: 600px;">
        <div class="card p-4">
            
            <!-- Vung thong bao loi hoac thanh cong -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($student): ?>
                <!-- Form cap nhat thong tin sinh vien -->
                <form method="post" action="">
                    <!-- Input an chua ID dung cho menh de WHERE cua cau UPDATE -->
                    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">

                    <!-- O nhap ho ten -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= htmlspecialchars($student['name']) ?>" required>
                    </div>

                    <!-- O nhap email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($student['email']) ?>" required>
                    </div>

                    <!-- O nhap so dien thoai -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?= htmlspecialchars($student['phone'] ?: '') ?>">
                    </div>

                    <!-- O nhap ngay sinh (Bai tap 08) -->
                    <div class="mb-4">
                        <label for="birthday" class="form-label fw-semibold">Ngày sinh</label>
                        <input type="date" class="form-control" id="birthday" name="birthday" 
                               value="<?= htmlspecialchars($student['birthday'] ?: '') ?>">
                    </div>

                    <!-- Nút bam dieu huong va submit -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="list_students.php" class="btn btn-secondary">Quay lại danh sách</a>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center mt-3">
                    <a href="list_students.php" class="btn btn-primary">Quay lại danh sách</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer chan trang -->
    <footer class="text-center py-4 bg-white border-top text-muted mt-auto">
        <div class="container">
            <small>&copy; 2026 - Nguyễn Anh Quân (2001230717) - Lập trình mã nguồn mở</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
