<?php
// Nap thong tin ket noi CSDL tu connect.php (Bai tap 01)
require 'connect.php';

// Nhan tu khoa tim kiem tu parameter GET (Bai tap 07 & 09)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Thiet lap cac cot cho phep sap xep va nhan tham so sap xep (Bai tap 11)
$allowedSortColumns = ['id', 'name', 'email', 'phone', 'birthday'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $allowedSortColumns) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) && strtolower($_GET['order']) === 'asc' ? 'ASC' : 'DESC';

// Xac dinh chieu huong sap xep nguoc lai khi nhan chuot vao tieu de cot (Bai tap 11)
$nextOrder = ($order === 'ASC') ? 'desc' : 'asc';

// Thiet lap phan trang: hien thi toi da 5 ban ghi mot trang (Bai tap 07)
$limit = 5; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Lay tong so ban ghi thoa man de phan trang, su dung Prepared Statement an toan (Bai tap 10)
$sqlCount = "SELECT COUNT(*) FROM students WHERE name LIKE :keyword";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->execute([':keyword' => "%$keyword%"]);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// Dam bao so trang hien tai khong vuot qua gioi han trang
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// Lay thong tin sinh vien phan trang, co sap xep va tim kiem bang Prepared Statement (Bai tap 08, 09, 10, 11)
$sql = "SELECT * FROM students 
        WHERE name LIKE :keyword 
        ORDER BY {$sort} {$order} 
        LIMIT :limit OFFSET :offset";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/**
 * Ham lay URL sap xep dong nhung van giu nguyen keyword tim kiem (Bai tap 11)
 */
function getSortUrl($column, $currentSort, $currentOrder, $keyword) {
    $nextOrder = ($currentSort === $column && $currentOrder === 'ASC') ? 'desc' : 'asc';
    return "?keyword=" . urlencode($keyword) . "&sort={$column}&order={$nextOrder}&page=1";
}

/**
 * Ham lay bieu tuong mui ten tang/giam hien thi canh ten cot (Bai tap 11)
 */
function getSortIcon($column, $currentSort, $currentOrder) {
    if ($currentSort !== $column) {
        return '<span class="text-muted" style="font-size: 0.8rem;">↕</span>';
    }
    return $currentOrder === 'ASC' ? '▲' : '▼';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>
    <!-- Giao dien Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <!-- Header tieu de trang -->
    <header class="app-header">
        <div class="container text-center">
            <h1 class="app-title">Hệ Thống Quản Lý Sinh Viên</h1>
            <p class="lead mb-0 text-white-50">Bài tập thực hành Lập trình mã nguồn mở - Lab 4 (PDO & MySQL)</p>
        </div>
    </header>

    <main class="container mb-5">
        
        <!-- Form tim kiem va nut them sinh vien (Bai tap 07, 09, 04) -->
        <div class="row align-items-center mb-4">
            <div class="col-md-8 mb-3 mb-md-0">
                <form method="get" class="row g-2">
                    <!-- Luu tru trang thai sort hien tai khi tim kiem -->
                    <?php if (isset($_GET['sort'])): ?>
                        <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort']) ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['order'])): ?>
                        <input type="hidden" name="order" value="<?= htmlspecialchars($_GET['order']) ?>">
                    <?php endif; ?>
                    
                    <div class="col-sm-8">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search text-muted" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                            </span>
                            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" 
                                   class="form-control border-start-0" placeholder="Nhập họ tên sinh viên cần tìm...">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                    </div>
                </form>
            </div>
            
            <div class="col-md-4 text-md-end">
                <a href="add_student.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3v-3z"/>
                    </svg>
                    Thêm sinh viên mới
                </a>
            </div>
        </div>

        <!-- Bang hien thi du lieu sinh vien (Bai tap 03, 08, 11) -->
        <div class="card p-0 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <!-- Sap xep theo ID -->
                                    <a class="sort-link" href="<?= getSortUrl('id', $sort, $order, $keyword) ?>">
                                        # <?= getSortIcon('id', $sort, $order) ?>
                                    </a>
                                </th>
                                <th>
                                    <!-- Sap xep theo Họ va ten -->
                                    <a class="sort-link" href="<?= getSortUrl('name', $sort, $order, $keyword) ?>">
                                        Họ và tên <?= getSortIcon('name', $sort, $order) ?>
                                    </a>
                                </th>
                                <th>
                                    <!-- Sap xep theo Email -->
                                    <a class="sort-link" href="<?= getSortUrl('email', $sort, $order, $keyword) ?>">
                                        Email <?= getSortIcon('email', $sort, $order) ?>
                                    </a>
                                </th>
                                <th>Số điện thoại</th>
                                <th>
                                    <!-- Sap xep theo Ngày sinh -->
                                    <a class="sort-link" href="<?= getSortUrl('birthday', $sort, $order, $keyword) ?>">
                                        Ngày sinh <?= getSortIcon('birthday', $sort, $order) ?>
                                    </a>
                                </th>
                                <th class="text-center" style="width: 180px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($students): ?>
                                <?php foreach ($students as $index => $row): ?>
                                    <tr>
                                        <td><?= $offset + $index + 1 ?></td>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                        <td><?= htmlspecialchars($row['phone'] ?: '-') ?></td>
                                        <!-- Dinh dang ngay sinh theo chuan DD/MM/YYYY truoc khi hien thi (Bai tap 08) -->
                                        <td>
                                            <?= $row['birthday'] ? date('d/m/Y', strtotime($row['birthday'])) : '-' ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <!-- Link di den trang sua doi (Bai tap 06) -->
                                                <a href="edit_student.php?id=<?= $row['id'] ?>" class="action-btn action-btn-edit">
                                                    Sửa
                                                </a>
                                                <!-- Link di den trang xoa kem confirm JS (Bai tap 05) -->
                                                <a href="delete_student.php?id=<?= $row['id'] ?>" 
                                                   class="action-btn action-btn-delete"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên: <?= htmlspecialchars(addslashes($row['name'])) ?> không?')">
                                                    Xóa
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-people text-black-50" viewBox="0 0 16 16">
                                                <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM6 2a2 2 0 1 1-3.998-.002A2 2 0 0 1 6 2ZM3 0a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                                            </svg>
                                        </div>
                                        Không tìm thấy sinh viên nào.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Dieu huong phan trang (Bai tap 07) -->
        <?php if ($totalPages > 1): ?>
            <nav class="d-flex justify-content-center mt-4">
                <ul class="pagination">
                    <!-- Ve trang dau va trang truoc -->
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>&order=<?= $order ?>&page=1">Đầu</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>&order=<?= $order ?>&page=<?= $page - 1 ?>">Trước</a>
                        </li>
                    <?php endif; ?>

                    <!-- Cac so trang -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>&order=<?= $order ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Toi trang sau va trang cuoi -->
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>&order=<?= $order ?>&page=<?= $page + 1 ?>">Sau</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>&order=<?= $order ?>&page=<?= $totalPages ?>">Cuối</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    </main>

    <!-- Footer chan trang -->
    <footer class="text-center py-4 bg-white border-top text-muted mt-auto">
        <div class="container">
            <small>&copy; 2026 - Nguyễn Anh Quân (2001230717) - Lập trình mã nguồn mở</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
