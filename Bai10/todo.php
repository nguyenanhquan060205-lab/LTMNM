<?php
// Đường dẫn tập tin lưu trữ dữ liệu To-Do dạng JSON
$file = 'todo.json';

// Tự động khởi tạo file JSON trống nếu tập tin chưa tồn tại
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Nhận hành động yêu cầu từ phía Client (GET hoặc POST)
$action = $_GET['action'] ?? '';
$todos = json_decode(file_get_contents($file), true); // Đọc file và chuyển đổi dữ liệu JSON sang mảng PHP

// Xử lý dữ liệu gửi lên nếu phương thức là POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') { // Hành động thêm công việc mới
        $text = $_POST['text'] ?? '';
        if (trim($text) !== '') {
            $todos[] = [
                'id' => uniqid(), // Tạo ID độc nhất ngẫu nhiên cho công việc
                'text' => htmlspecialchars($text), // Lọc XSS cho tiêu đề
                'completed' => false // Mặc định trạng thái chưa hoàn thành
            ];
            file_put_contents($file, json_encode($todos, JSON_UNESCAPED_UNICODE)); // Lưu lại vào file JSON
        }
    } elseif ($action === 'toggle') { // Hành động đảo trạng thái hoàn thành (complete)
        $id = $_POST['id'] ?? '';
        foreach ($todos as &$todo) {
            if ($todo['id'] === $id) {
                $todo['completed'] = !$todo['completed']; // Đảo ngược giá trị boolean
                break;
            }
        }
        file_put_contents($file, json_encode($todos, JSON_UNESCAPED_UNICODE)); // Lưu cập nhật
    } elseif ($action === 'delete') { // Hành động xóa công việc
        $id = $_POST['id'] ?? '';
        // Lọc loại bỏ phần tử có ID trùng khớp và thiết lập lại chỉ số index của mảng
        $todos = array_values(array_filter($todos, fn($todo) => $todo['id'] !== $id));
        file_put_contents($file, json_encode($todos, JSON_UNESCAPED_UNICODE)); // Lưu cập nhật
    }
}

// Thiết lập header trả về kiểu dữ liệu JSON
header('Content-Type: application/json');
echo json_encode($todos, JSON_UNESCAPED_UNICODE); // Xuất mảng việc cần làm ra JSON
