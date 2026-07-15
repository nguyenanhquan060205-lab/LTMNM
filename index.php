<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo bài tập Buổi 4 - Nguyễn Anh Quân</title>
    <!-- Giao dien Bootstrap 5 don gian, tinh te -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="container mb-5">
        <div class="card shadow-sm p-4 bg-white">
            <h2 class="text-center mb-2 fw-bold text-dark">Báo Cáo Bài Tập Buổi 4</h2>
            <p class="text-center text-muted mb-4">Họ và tên: Nguyễn Anh Quân - MSSV: 2001230717</p>

            <!-- Bang danh sach 11 bai tap rieng biet lien ket truc tiep den tung folder -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 15%;" class="text-center">Bài tập</th>
                            <th>Tên bài tập / Chức năng</th>
                            <th style="width: 25%;" class="text-center">Liên kết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Bai tap 01 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 1</td>
                            <td>Kết nối CSDL bằng PDO</td>
                            <td class="text-center">
                                <a href="baitap01/connect.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 02 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 2</td>
                            <td>Tạo bảng và thêm dữ liệu mẫu</td>
                            <td class="text-center">
                                <a href="baitap02/index.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 03 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 3</td>
                            <td>Hiển thị danh sách sinh viên</td>
                            <td class="text-center">
                                <a href="baitap03/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 04 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 4</td>
                            <td>Thêm sinh viên mới (Form + Prepared Statement)</td>
                            <td class="text-center">
                                <a href="baitap04/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 05 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 5</td>
                            <td>Xóa sinh viên theo ID (Confirm xác nhận)</td>
                            <td class="text-center">
                                <a href="baitap05/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 06 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 6</td>
                            <td>Sửa và cập nhật thông tin sinh viên</td>
                            <td class="text-center">
                                <a href="baitap06/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 07 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 7</td>
                            <td>Phân trang và Tìm kiếm danh sách sinh viên</td>
                            <td class="text-center">
                                <a href="baitap07/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 08 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 8</td>
                            <td>Thêm cột Ngày sinh vào bảng & Form</td>
                            <td class="text-center">
                                <a href="baitap08_09_10_11/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 09 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 9</td>
                            <td>Tìm kiếm sinh viên theo tên gần đúng</td>
                            <td class="text-center">
                                <a href="baitap08_09_10_11/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 10 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 10</td>
                            <td>Chuyển toàn bộ truy vấn sang Prepared Statement</td>
                            <td class="text-center">
                                <a href="baitap08_09_10_11/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>

                        <!-- Bai tap 11 -->
                        <tr>
                            <td class="text-center fw-bold">Bài 11</td>
                            <td>Sắp xếp danh sách sinh viên theo cột</td>
                            <td class="text-center">
                                <a href="baitap08_09_10_11/list_students.php" target="_blank" class="btn btn-primary btn-sm w-100">Xem</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-3 text-muted">
                <small>&copy; 2026 - Nguyễn Anh Quân - Lập trình mã nguồn mở - Khoa CNTT - HUIT</small>
            </div>
        </div>
    </div>

</body>
</html>
