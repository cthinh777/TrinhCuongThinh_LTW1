
<?php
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

$pdo = null;
$students = [];
$error = "";

$keyword = trim($_GET['keyword'] ?? '');

try {
    // Kết nối SQLite
    $pdo = new PDO("sqlite:" . __DIR__ . "/data/student_db.sqlite");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tìm kiếm sinh viên theo họ tên
    if ($keyword != "") {
        $sql = "SELECT * FROM students
                WHERE fullname LIKE ?
                ORDER BY id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(["%$keyword%"]);
    } else {
        // Hiển thị toàn bộ danh sách
        $sql = "SELECT * FROM students ORDER BY id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    // Chuyển kết quả thành mảng đối tượng Student
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $students[] = new Student(
            $row['id'],
            $row['studentcode'],
            $row['fullname'],
            $row['phone'],
            $row['gender']
        );
    }

} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $pdo = null;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h4 class="mb-3">DANH SÁCH SINH VIÊN</h4>

    <!-- Form tìm kiếm -->
    <form method="GET" action="" class="d-flex mb-3">
        <input type="text"
               name="keyword"
               class="form-control me-2"
               placeholder="Nhập họ tên sinh viên..."
               value="<?= htmlspecialchars($keyword) ?>">

        <button type="submit" class="btn btn-primary">
            Tìm kiếm
        </button>
    </form>

    <?php if ($error != ""): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php else: ?>

        <p>Tìm thấy <?= count($students) ?> sinh viên</p>

        <table class="table table-bordered table-hover">

            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $index => $sv): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($sv->maSV) ?></td>
                            <td><?= htmlspecialchars($sv->hoTen) ?></td>
                            <td><?= htmlspecialchars($sv->dienThoai ?? '') ?></td>
                            <td><?= htmlspecialchars($sv->gioiTinh) ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            Không tìm thấy sinh viên nào!
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>

        </table>

    <?php endif; ?>

</div>

</body>
</html>
