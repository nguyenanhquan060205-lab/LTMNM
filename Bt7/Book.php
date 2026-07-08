<?php
// Định nghĩa Lớp cha Book (Sách thông thường)
class Book {
    public string $title;
    public string $author;
    public float $price;

    public function __construct(string $title, string $author, float $price) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    public function getDetails(): string {
        return "Sách: {$this->title} | Tác giả: {$this->author} | Giá: " . number_format($this->price, 0, ',', '.') . " VND";
    }
}
