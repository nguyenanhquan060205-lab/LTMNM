-- Khoi tao cau truc bang students luu thong tin co ban cua sinh vien
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Them cac ban ghi sinh vien ban dau vao bang
INSERT INTO students (name, email, phone) VALUES
('Nguyen Van A', 'a@example.com', '0123456789'),
('Tran Thi B', 'b@example.com', '0987654321');
