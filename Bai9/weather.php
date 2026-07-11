<?php
// Lấy tên thành phố từ tham số GET 'city' truyền qua URL, đồng thời chuyển đổi thành chữ thường
$city = strtolower($_GET['city'] ?? '');

// Mảng liên kết (Associative Array) đóng vai trò là cơ sở dữ liệu thời tiết giả lập
$data = [
    "hanoi" => ["temp" => 30, "desc" => "Nắng đẹp"],
    "danang" => ["temp" => 32, "desc" => "Có mây"],
];

// Thiết lập Response Header chỉ định dữ liệu đầu ra là JSON
header('Content-Type: application/json');

// Tìm dữ liệu tương ứng với thành phố trong mảng, nếu không tồn tại thì sử dụng dữ liệu mặc định fallback
echo json_encode($data[$city] ?? ["temp" => 0, "desc" => "Không có dữ liệu"]);
?>
