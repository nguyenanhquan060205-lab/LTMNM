<?php
// Đăng ký Autoloader tải tự động các lớp theo namespace TRƯỚC khi khởi chạy Session
spl_autoload_register(function ($class) {
    // Chuyển đổi tên namespace (Ví dụ: App\Students\Student) thành đường dẫn tương ứng
    $classPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (file_exists($classPath)) {
        require_once $classPath;
    }
});

// Bắt đầu session để lưu danh sách sinh viên tương tác
session_start();

use App\Students\Student;

$message = "";
$messageType = "";

// Khởi tạo mảng lưu trữ sinh viên trong session
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Xử lý các sự kiện POST từ form tương tác
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name = trim($_POST['name'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $studentID = trim($_POST['student_id'] ?? '');

        if ($name !== '' && $age > 0 && $studentID !== '') {
            // Kiểm tra trùng lặp mã số sinh viên
            $exists = false;
            foreach ($_SESSION['students'] as $s) {
                if ($s->studentID === $studentID) {
                    $exists = true;
                    break;
                }
            }

            if ($exists) {
                $message = "Lỗi: Mã số sinh viên {$studentID} đã tồn tại trong danh sách.";
                $messageType = "error";
            } else {
                // Tạo mới đối tượng Student (Tự động nạp qua Autoloader & Namespace)
                $student = new Student($name, $age, $studentID);
                $_SESSION['students'][] = $student;
                $message = "Đã thêm sinh viên '{$name}' thành công.";
                $messageType = "success";
            }
        } else {
            $message = "Lỗi: Vui lòng nhập đầy đủ thông tin hợp lệ.";
            $messageType = "error";
        }
    } elseif ($_POST['action'] === 'delete') {
        $deleteID = $_POST['student_id'] ?? '';
        foreach ($_SESSION['students'] as $key => $s) {
            if ($s->studentID === $deleteID) {
                unset($_SESSION['students'][$key]);
                // Đánh lại chỉ mục mảng
                $_SESSION['students'] = array_values($_SESSION['students']);
                $message = "Đã xóa sinh viên có MSSV: {$deleteID} khỏi danh sách.";
                $messageType = "success";
                break;
            }
        }
    } elseif ($_POST['action'] === 'clear') {
        $_SESSION['students'] = [];
        $message = "Đã làm trống danh sách sinh viên.";
        $messageType = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sinh viên - Autoloading & Namespace</title>
    <style>
        * {
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h2, h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px 12px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        .btn-primary:hover {
            background-color: #2980b9;
        }
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #2c3e50;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .actions-cell {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            font-size: 0.9em;
            color: #7f8c8d;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ứng dụng Quản lý Sinh viên (Bài 8)</h2>
        <p>Sử dụng Namespace <code>App\Students</code> và cơ chế Autoloading <code>spl_autoload_register</code></p>

        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Form Thêm sinh viên -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 6px; margin-bottom: 25px; border: 1px solid #e9ecef;">
            <h3>Thêm Sinh viên mới</h3>
            <form action="" method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="student_id">Mã số sinh viên (MSSV)</label>
                    <input type="text" id="student_id" name="student_id" placeholder="Ví dụ: SV001" required>
                </div>
                <div class="form-group">
                    <label for="name">Họ và tên</label>
                    <input type="text" id="name" name="name" placeholder="Ví dụ: Nguyễn Anh Quân" required>
                </div>
                <div class="form-group">
                    <label for="age">Tuổi</label>
                    <input type="number" id="age" name="age" min="1" max="150" placeholder="Ví dụ: 21" required>
                </div>
                <button type="submit" class="btn btn-primary">Thêm sinh viên</button>
            </form>
        </div>

        <!-- Danh sách sinh viên -->
        <h3>Danh sách Sinh viên</h3>
        <?php if (empty($_SESSION['students'])): ?>
            <p style="font-style: italic; color: #7f8c8d;">Chưa có sinh viên nào trong danh sách.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>MSSV</th>
                        <th>Họ và tên</th>
                        <th>Tuổi</th>
                        <th>Thông tin chi tiết (getDetails)</th>
                        <th style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['students'] as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s->studentID) ?></td>
                            <td><?= htmlspecialchars($s->name) ?></td>
                            <td><?= htmlspecialchars($s->age) ?></td>
                            <td><code><?= htmlspecialchars($s->getDetails()) ?></code></td>
                            <td class="actions-cell">
                                <form action="" method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="student_id" value="<?= htmlspecialchars($s->studentID) ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <form action="" method="post" style="margin-top: 15px;">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-secondary">Xóa toàn bộ danh sách</button>
            </form>
        <?php endif; ?>

        <div class="footer">
            Bài tập OOP PHP - Autoloading & Namespace
        </div>
    </div>
</body>
</html>
