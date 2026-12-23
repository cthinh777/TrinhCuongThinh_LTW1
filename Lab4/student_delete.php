<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$dao = new StudentDAO();

// Nhận ID từ URL bằng GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID sinh viên không hợp lệ!");
}

// Kiểm tra sinh viên có tồn tại không
$student = $dao->getById($id);

if (!$student) {
    die("Không tìm thấy sinh viên!");
}

$error = "";

// Nhận dữ liệu bằng POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        // Thực hiện xóa sinh viên
        $result = $dao->delete($id);

        if ($result) {
            header("Location: student_index.php");
            exit;
        } else {
            $error = "Xóa sinh viên thất bại!";
        }

    } catch (mysqli_sql_exception $e) {
        $error = "Lỗi khi xóa sinh viên!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xóa sinh viên</title>
</head>
<body>

<h2>XÁC NHẬN XÓA SINH VIÊN</h2>

<?php if ($error !== ''): ?>
    <p style="color:red">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<p>Bạn có chắc chắn muốn xóa sinh viên này không?</p>

<p>
    <strong>Mã sinh viên:</strong>
    <?= htmlspecialchars($student->studentCode) ?>
</p>

<p>
    <strong>Họ tên:</strong>
    <?= htmlspecialchars($student->fullName) ?>
</p>

<p>
    <strong>Số điện thoại:</strong>
    <?= htmlspecialchars($student->phone ?? '') ?>
</p>

<p>
    <strong>Giới tính:</strong>
    <?= htmlspecialchars($student->gender) ?>
</p>

<form method="POST"
      action="student_delete.php?id=<?= $id ?>"
      onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?')">

    <button type="submit">Xác nhận xóa</button>

    <a href="student_index.php">Quay lại</a>

</form>

</body>
</html>
