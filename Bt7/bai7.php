<?php
/**
 * Bài tập 07: Thử nghiệm Hệ thống Quản lý Thư viện
 */

// Nhập các lớp đã được tách file
require_once 'Book.php';
require_once 'Ebook.php';

// Khởi tạo đối tượng
$paperBook = new Book("Lap trinh Ma Nguon Mo", "Nguyễn Anh Quân", 150000);
$ebook = new Ebook("Lap Trinh Ma Nguon Mo", "Nguyễn Anh Quân", 99000, 12.8);

// Xử lý khi nhận yêu cầu AJAX tải xuống từ Javascript
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'download') {
    // Trả về chuỗi kết quả từ phương thức download() của lớp Ebook
    echo $ebook->download();
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thử nghiệm Thư viện - OOP PHP</title>
</head>

<body>

    <h2>Hệ thống quản lý thư viện (Bài 7)</h2>

    <!-- Thử nghiệm Book -->
    <div>
        <h3>Thử nghiệm lớp Book:</h3>
        <p><?= htmlspecialchars($paperBook->getDetails()) ?></p>
    </div>

    <hr>

    <!-- Thử nghiệm Ebook -->
    <div>
        <h3>Thử nghiệm lớp Ebook:</h3>
        <p><?= htmlspecialchars($ebook->getDetails()) ?></p>

        <!-- Nút bấm tải xuống Ebook -->
        <button id="downloadBtn" onclick="handleDownload()">Tải xuống Ebook (Downloadable)</button>

        <!-- Trạng thái hiển thị trong quá trình tải -->
        <p id="status" style="display: none;"></p>

        <!-- Kết quả hiển thị khi hoàn tất -->
        <p id="result" style="display: none;"></p>
    </div>

    <script>
    function handleDownload() {
        const btn = document.getElementById('downloadBtn');
        const status = document.getElementById('status');
        const result = document.getElementById('result');

        // Reset và hiển thị trạng thái "Đang tải..."
        result.style.display = 'none';
        status.style.display = 'block';
        status.innerHTML = 'Đang tải...';
        btn.disabled = true;

        // Chuẩn bị dữ liệu gửi lên PHP
        const formData = new FormData();
        formData.append('action', 'download');

        // Gửi request AJAX (fetch) lên PHP
        fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Tạo độ trễ 1.5 giây để thấy rõ chữ "Đang tải..."
                setTimeout(() => {
                    status.style.display = 'none';
                    result.style.display = 'block';
                    result.innerHTML = '<strong>Kết quả:</strong> ' + data;
                    btn.disabled = false;
                }, 1500);
            })
            .catch(error => {
                status.style.display = 'none';
                result.style.display = 'block';
                result.innerHTML = '<strong>Lỗi:</strong> Tải xuống thất bại.';
                btn.disabled = false;
            });
    }
    </script>

</body>

</html>