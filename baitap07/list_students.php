<?php
// Nap file cau hinh ket noi Database qua PDO
require 'connect.php';

// Lay tu khoa tim kiem theo ten tu tham so GET
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Thiet lap phan trang: moi trang hien thi toi da 5 dong du lieu
$limit = 5; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Truy van dem tong so records thoa man dieu kien tim kiem de tinh tong so trang
$sqlCount = "SELECT COUNT(*) FROM students WHERE name LIKE :keyword";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->execute([':keyword' => "%$keyword%"]);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// Truy van lay danh sach sinh vien theo trang hien tai va tu khoa
$sql = "SELECT * FROM students 
        WHERE name LIKE :keyword
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên - Bài tập 07</title>
    <!-- Giao dien Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Danh sách sinh viên</h2>
    
    <!-- Form tim kiem sinh vien theo ten -->
    <form method="get" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>"
                   class="form-control" placeholder="Nhập tên cần tìm">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </div>
        <div class="col-md-6 text-end">
            <a href="add_student.php" class="btn btn-success">Thêm sinh viên mới</a>
        </div>
    </form>
    
    <!-- Bang hien thi danh sach sinh vien -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th class="text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($students): ?>
                <?php foreach ($students as $index => $row): ?>
                <tr>
                    <td><?= $offset + $index + 1 ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?: '-') ?></td>
                    <td class="text-center">
                        <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-2">Sửa</a>
                        <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Không có dữ liệu</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Bo thanh dieu huong phan trang -->
    <?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination">
            <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=1">Đầu</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page - 1 ?>">Trước</a>
            </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <li class="page-item">
                <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page + 1 ?>">Sau</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $totalPages ?>">Cuối</a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
    
    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-secondary">Quay lại Trang chính</a>
    </div>
</body>
</html>
