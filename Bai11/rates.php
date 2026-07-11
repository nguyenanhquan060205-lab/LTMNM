<?php
// Địa chỉ URL API lấy tỷ giá mở không cần API Key (Base: USD)
$apiUrl = 'https://open.er-api.com/v6/latest/USD';
$fallbackFile = 'rates.json'; // Tên file dự phòng offline

// Tải dữ liệu JSON trực tiếp từ API thực tế thông qua máy chủ (sử dụng toán tử @ để bỏ qua Warning nếu mất mạng)
$jsonData = @file_get_contents($apiUrl);

if ($jsonData === false) {
    // Nếu API thực tế bị lỗi kết nối, đọc dữ liệu dự phòng từ file JSON cục bộ
    $jsonData = file_exists($fallbackFile) ? file_get_contents($fallbackFile) : json_encode([
        "base_code" => "USD",
        "rates" => ["VND" => 25450, "EUR" => 0.92, "JPY" => 158.2, "GBP" => 0.78, "AUD" => 1.51]
    ]);
} else {
    // Nếu lấy dữ liệu trực tuyến thành công, cập nhật đè dữ liệu mới vào file JSON dự phòng
    file_put_contents($fallbackFile, $jsonData);
}

// Thiết lập phản hồi trả về kiểu JSON gửi cho Client JS
header('Content-Type: application/json');
echo $jsonData;
