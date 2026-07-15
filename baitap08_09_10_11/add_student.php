<?php
// Nap cau hinh ket noi CSDL tu file connect.php
require 'connect.php';

$error = '';
$success = '';

// Xu ly when form duoc submit qua phuong thuc POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    // Nhan gia tri ngay sinh tu Form gui len (Bai tap 08)
    $birthday = isset($_POST['birthday']) ? trim($_POST['birthday']) : '';

    if (empty($name) || empty($email)) {
        $error = 'Họ tên và Email là bắt buộc.';
    } else {
        try {
            // Su dung Prepared Statement de bao mat khoi SQL Injection (Bai tap 10)
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone, birthday) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $email,
                $phone === '' ? null : $phone,
                $birthday === '' ? null : $birthday // Luu tru ngay sinh vao DB (Bai tap 08)
            ]);
            $success = 'Thêm sinh viên mới thành công!';
            $_POST = [];
        } catch (PDOException $e) {
            // Bat loi email trung lap bang ma code loi 23000
            if ($e->getCode() == '23000') {
                $error = 'Email này đã tồn tại trong hệ thống. Vui lòng nhập email khác.';
            } else {
                $error = 'Lỗi cơ sở dữ liệu: ' . $e->getMessage();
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
    <title>Thêm sinh viên</title>
    <!-- Giao dien Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- Header tieu de trang -->
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Thêm Sinh Viên Mới</h1>
            <p class="lead mb-0 text-white-50">Nhập thông tin sinh viên và lưu vào cơ sở dữ liệu</p>
        </div>
    </header>

    <main class="container mb-5" style="max-width: 600px;">
        <div class="card p-4">
            
            <!-- Vung hien thi cac thong bao loi hoac thanh cong -->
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

            <!-- Form nhap thong tin hoc sinh -->
            <form method="post" action="">
                <!-- O nhap ho va ten sinh vien -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required>
                </div>

                <!-- O nhap dia chi email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                </div>

                <!-- O nhap so dien thoai -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Số điện thoại</label>
                    <input type="text" class="form-control" id="phone" name="phone" 
                           value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                </div>

                <!-- O nhap ngay sinh sinh vien (Bai tap 08) -->
                <div class="mb-4">
                    <label for="birthday" class="form-label fw-semibold">Ngày sinh</label>
                    <input type="date" class="form-control" id="birthday" name="birthday" 
                           value="<?= isset($_POST['birthday']) ? htmlspecialchars($_POST['birthday']) : '' ?>">
                </div>

                <!-- Cac nut bam chuyen trang va Submit form -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="list_students.php" class="btn btn-secondary">Quay lại danh sách</a>
                    <button type="submit" class="btn btn-primary">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Chieu footer chan trang -->
    <footer class="text-center py-4 bg-white border-top text-muted mt-auto">
        <div class="container">
            <small>&copy; 2026 - Nguyễn Anh Quân (2001230717) - Lập trình mã nguồn mở</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
