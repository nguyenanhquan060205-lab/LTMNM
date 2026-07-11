<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Mật khẩu truy cập MySQL mặc định của Laragon là rỗng
$db = 'web_lab3'; // Tên cơ sở dữ liệu làm việc

// 1. Thực hiện kết nối tới hệ quản trị MySQL (dùng toán tử @ để ẩn cảnh báo kết nối lỗi)
$conn = @new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Kết nối MySQL thất bại: ' . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit;
}

// Tự động khởi tạo Database nếu nó chưa tồn tại trên MySQL Server
$conn->query("CREATE DATABASE IF NOT EXISTS $db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($db); // Chọn database vừa khởi tạo để thực thi truy vấn

// Tự động tạo bảng dữ liệu users để chứa thông tin đăng ký nếu bảng chưa tồn tại
$tableSql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($tableSql);

// 2. Tiếp nhận và xử lý yêu cầu đăng ký tài khoản từ phía Client
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    header('Content-Type: application/json'); // Phản hồi thông báo bằng định dạng JSON

    // Xác thực (Validation) bảo mật cơ bản ở phía Server
    if (strlen($username) < 5 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu đăng ký không hợp lệ!'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Thực hiện băm (hash) mật khẩu an toàn chống rò rỉ dữ liệu bằng thuật toán BCRYPT
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Sử dụng Prepared Statement để biên dịch sẵn SQL ngăn chặn triệt để tấn công SQL Injection
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword); // Gán giá trị biến vào tham số truy vấn

    if ($stmt->execute()) {
        // Đăng ký thành công
        echo json_encode(['success' => true, 'message' => 'Đăng ký tài khoản thành công!'], JSON_UNESCAPED_UNICODE);
    } else {
        // Kiểm tra xem lỗi trả về có phải là lỗi trùng khóa duy nhất (duplicate username) mã lỗi 1062
        if ($conn->errno === 1062) {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập đã tồn tại trên hệ thống!'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $conn->error], JSON_UNESCAPED_UNICODE);
        }
    }
    $stmt->close(); // Đóng kết nối prepared statement
}
$conn->close(); // Đóng kết nối cơ sở dữ liệu MySQL