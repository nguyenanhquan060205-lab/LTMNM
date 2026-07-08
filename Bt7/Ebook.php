<?php
// Nhúng các file cần thiết
require_once 'Book.php';
require_once 'Downloadable.php';

// Định nghĩa Lớp con Ebook kế thừa Book và triển khai Downloadable
class Ebook extends Book implements Downloadable {
    public float $fileSize; // Dung lượng file tính bằng MB

    public function __construct(string $title, string $author, float $price, float $fileSize) {
        // Gọi hàm khởi tạo của lớp cha Book
        parent::__construct($title, $author, $price);
        $this->fileSize = $fileSize;
    }

    // Triển khai phương thức download() từ Interface Downloadable
    public function download(): string {
        return "Đang tải xuống sách điện tử '{$this->title}' ({$this->fileSize} MB)... Tải xuống hoàn tất thành công!";
    }

    // Ghi đè phương thức getDetails() của lớp cha Book
    public function getDetails(): string {
        return parent::getDetails() . " | Dung lượng: {$this->fileSize} MB";
    }
}
