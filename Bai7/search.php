<?php
// Lấy từ khóa truy vấn từ tham số URL 'q' bằng phương thức GET, chuyển toàn bộ thành chữ thường để không phân biệt hoa thường
$keyword = strtolower($_GET['q'] ?? '');

// Mảng danh sách sản phẩm mẫu làm cơ sở dữ liệu giả lập
$products = [
    ["name" => "Iphone 15", "price" => 30000000],
    ["name" => "Samsung S24", "price" => 25000000]
];

// Lọc mảng sản phẩm bằng cách kiểm tra sự xuất hiện của từ khóa ($keyword) trong tên sản phẩm ($p['name'])
$result = array_filter($products, fn($p) => strpos(strtolower($p['name']), $keyword) !== false);

// Thiết lập tiêu đề Response Header gửi về trình duyệt chỉ định dữ liệu là định dạng JSON
header('Content-Type: application/json');

// Encode mảng kết quả sang chuỗi JSON và trả về. Dùng array_values để reset chỉ số mảng liên tục từ 0
echo json_encode(array_values($result));
?>
