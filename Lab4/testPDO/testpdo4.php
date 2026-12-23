<?php
session_start();
class Student {
    public $id;
    public $maSV;
    public $hoTen;
    public $dienThoai;
    public $gioiTinh;

    public function __construct($id, $maSV, $hoTen, $dienThoai, $gioiTinh) {
        $this->id = $id;
        $this->maSV = $maSV;
        $this->hoTen = $hoTen;
        $this->dienThoai = $dienThoai;
        $this->gioiTinh = $gioiTinh;
    }
}

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Ket noi SQLite, dung cung file database voi test-pdo3.php.
$dataDir = __DIR__ . "/data";
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}
$dbFile = $dataDir . "/student_db.sqlite";

$pdo = null;
$error = "";
$students = [];
$keyword = trim($_GET['keyword'] ?? '');
$action = $_GET['action'] ?? 'list';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

try {
    $pdo = new PDO(
        "sqlite:" . $dbFile,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // Them sinh vien
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $maSV = trim($_POST['maSV'] ?? '');
        $hoTen = trim($_POST['hoTen'] ?? '');
        $dienThoai = trim($_POST['dienThoai'] ?? '');
        $gioiTinh = $_POST['gioiTinh'] ?? '';

        if ($maSV === '' || $hoTen === '' || !in_array($gioiTinh, ['Nam', 'Nữ'], true)) {
            $error = "Vui lòng nhập mã sinh viên, họ tên và chọn giới tính hợp lệ.";
        } else {
            $student = new Student(null, $maSV, $hoTen, $dienThoai, $gioiTinh);

            $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                    VALUES (:studentcode, :fullname, :phone, :gender)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':studentcode' => $student->maSV,
                ':fullname' => $student->hoTen,
                ':phone' => $student->dienThoai,
                ':gender' => $student->gioiTinh
            ]);

            $_SESSION['message'] = "Thêm sinh viên thành công!";
            header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }

    // Cap nhat sinh vien
    if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $maSV = trim($_POST['maSV'] ?? '');
        $hoTen = trim($_POST['hoTen'] ?? '');
        $dienThoai = trim($_POST['dienThoai'] ?? '');
        $gioiTinh = $_POST['gioiTinh'] ?? '';

        if (!$editId || $editId <= 0) {
            $error = "ID sinh viên không hợp lệ.";
        } elseif ($maSV === '' || $hoTen === '' || !in_array($gioiTinh, ['Nam', 'Nữ'], true)) {
            $error = "Vui lòng nhập mã sinh viên, họ tên và chọn giới tính hợp lệ.";
        } else {
            $student = new Student($editId, $maSV, $hoTen, $dienThoai, $gioiTinh);

            $sql = "UPDATE students
                    SET studentcode = :studentcode,
                        fullname = :fullname,
                        phone = :phone,
                        gender = :gender
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':studentcode' => $student->maSV,
                ':fullname' => $student->hoTen,
                ':phone' => $student->dienThoai,
                ':gender' => $student->gioiTinh,
                ':id' => $student->id
            ]);

            $_SESSION['message'] = "Cập nhật sinh viên thành công!";
            header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }
    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$deleteId || $deleteId <= 0) {
            $error = "ID sinh viên không hợp lệ.";
        } else {
            $sql = "DELETE FROM students WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $deleteId]);

            $_SESSION['message'] = $stmt->rowCount() > 0
                ? "Xóa sinh viên thành công!"
                : "Không tìm thấy sinh viên cần xóa.";

            header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }

    $editStudent = null;
    if ($action === 'edit' && $id && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            $editStudent = new Student(
                $row['id'],
                $row['studentcode'],
                $row['fullname'],
                $row['phone'],
                $row['gender']
            );
        } else {
            $error = "Không tìm thấy sinh viên cần sửa.";
            $action = 'list';
        }
    }

    if ($action === 'list') {
        if ($keyword !== '') {
            $sql = "SELECT * FROM students
                    WHERE studentcode LIKE :keyword1
                       OR fullname LIKE :keyword2
                    ORDER BY id";
            $stmt = $pdo->prepare($sql);
            $searchValue = '%' . $keyword . '%';
            $stmt->execute([
                ':keyword1' => $searchValue,
                ':keyword2' => $searchValue
            ]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM students ORDER BY id");
            $stmt->execute();
        }

        while ($row = $stmt->fetch()) {
            $students[] = new Student(
                $row['id'],
                $row['studentcode'],
                $row['fullname'],
                $row['phone'],
                $row['gender']
            );
        }
    }

} catch (PDOException $e) {
    $error = "Có lỗi xảy ra. Hãy kiểm tra file SQLite, cấu trúc bảng hoặc mã sinh viên đã tồn tại.";
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$formStudent = null;
if ($action === 'edit' && isset($editStudent) && $editStudent) {
    $formStudent = $editStudent;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4 mb-5">

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= h($message) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $formStudent)): ?>
        <h4 class="mb-3"><?= $action === 'add' ? 'THÊM SINH VIÊN' : 'SỬA THÔNG TIN SINH VIÊN' ?></h4>

        <form method="POST" action="<?= $action === 'edit' ? '?action=edit&id=' . (int)$formStudent->id : '?action=add' ?>">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="maSV" class="form-control" required
                       value="<?= h($formStudent->maSV ?? ($_POST['maSV'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Họ tên</label>
                <input type="text" name="hoTen" class="form-control" required
                       value="<?= h($formStudent->hoTen ?? ($_POST['hoTen'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Điện thoại</label>
                <input type="text" name="dienThoai" class="form-control"
                       value="<?= h($formStudent->dienThoai ?? ($_POST['dienThoai'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <?php $selectedGender = $formStudent->gioiTinh ?? ($_POST['gioiTinh'] ?? ''); ?>
                <select name="gioiTinh" class="form-select" required>
                    <option value="">-- Chọn giới tính --</option>
                    <option value="Nam" <?= $selectedGender === 'Nam' ? 'selected' : '' ?>>Nam</option>
                    <option value="Nữ" <?= $selectedGender === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                <?= $action === 'add' ? 'Thêm sinh viên' : 'Lưu thay đổi' ?>
            </button>
            <a href="test-pdo4.php" class="btn btn-secondary">Quay lại</a>
        </form>

    <?php elseif ($action === 'list'): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">DANH SÁCH SINH VIÊN</h4>
            <a href="?action=add" class="btn btn-success">+ Thêm sinh viên</a>
        </div>

        <form method="GET" action="test-pdo4.php" class="row g-2 mb-3">
            <div class="col-md-10">
                <input type="text" name="keyword" class="form-control"
                       placeholder="Nhập mã sinh viên hoặc họ tên..."
                       value="<?= h($keyword) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
        </form>

        <p>Tìm thấy <?= count($students) ?> sinh viên</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $sv): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= h($sv->maSV) ?></td>
                            <td><?= h($sv->hoTen) ?></td>
                            <td><?= h($sv->gioiTinh) ?></td>
                            <td>
                                <a href="?action=edit&id=<?= (int)$sv->id ?>" class="btn btn-warning btn-sm">Sửa</a>

                                <form method="POST" action="?action=delete" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?');">
                                    <input type="hidden" name="id" value="<?= (int)$sv->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Không tìm thấy sinh viên nào!</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
