<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập 02: Tạo bảng và dữ liệu mẫu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Bài Tập 02</h1>
            <p class="lead mb-0 text-white-50">Tạo bảng students và thêm dữ liệu mẫu</p>
        </div>
    </header>
    <main class="container my-5" style="max-width: 800px;">
        <div class="card p-4">
            <h4 class="fw-bold mb-3 text-dark">Mã lệnh SQL khởi tạo bảng và thêm dữ liệu:</h4>
            <pre class="bg-light p-3 rounded text-dark border"><code>CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20)
);

INSERT INTO students (name, email, phone) VALUES
('Nguyen Van A', 'a@example.com', '0123456789'),
('Tran Thi B', 'b@example.com', '0987654321');</code></pre>
            <div class="text-center mt-4">
                <a href="../index.php" class="btn btn-secondary">Quay lại Trang chính</a>
            </div>
        </div>
    </main>
</body>
</html>
