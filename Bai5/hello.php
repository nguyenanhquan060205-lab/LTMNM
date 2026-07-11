<?php
// Đọc dữ liệu gửi lên từ phương thức POST bằng key 'name', sử dụng Null Coalescing Operator để đặt giá trị fallback là 'Bạn'
$name = $_POST['name'] ?? 'Bạn';

// Xuất chuỗi chào mừng và dùng hàm htmlspecialchars để lọc dữ liệu chống lỗ hổng Cross-Site Scripting (XSS)
echo "Xin chào, " . htmlspecialchars($name);
?>
