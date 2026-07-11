<?php
// Đường dẫn đến tập tin văn bản dùng làm cơ sở dữ liệu lưu lịch sử chat
$file = 'chat.txt';

// Kiểm tra xem yêu cầu gửi lên có chứa dữ liệu tin nhắn ('msg') qua phương thức POST hay không
if (isset($_POST['msg'])) {
    // Lưu tin nhắn mới vào cuối file, tự động xuống dòng và dùng cờ FILE_APPEND để ghi tiếp vào đuôi file
    file_put_contents($file, $_POST['msg'] . "\n", FILE_APPEND);
}

// Nếu tập tin chat.txt tồn tại, đọc toàn bộ nội dung của file thành một mảng (mỗi phần tử là một dòng tin nhắn)
// Bỏ qua ký tự xuống dòng nhờ cờ FILE_IGNORE_NEW_LINES. Nếu không có file, khởi tạo mảng rỗng
$messages = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];

// Khai báo Response Header trả về dữ liệu định dạng JSON
header('Content-Type: application/json');

// Xuất mảng tin nhắn ra định dạng chuỗi JSON gửi về máy khách
echo json_encode($messages);
?>
