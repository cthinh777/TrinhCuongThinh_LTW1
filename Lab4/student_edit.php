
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

$errors = [];

// Lấy dữ liệu ban đầu từ đối tượng Student
$student_code = $student->studentCode;
$full_name = $student->fullName;
$phone = $student->phone ?? '';
$gender = $student->gender;

// Nhận dữ liệu bằng POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_code = trim($_POST['studentcode'] ?? '');
    $full_name = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    // Validation
    if ($student_code === '') {
        $errors[] = "Mã sinh viên không được để trống!";
    }

    if ($full_name === '') {
        $errors[] = "Họ tên không được để trống!";
    }

    if ($phone !== '' && !preg_match('/^[0-9]{9,15}$/', $phone)) {
        $errors[] = "Số điện thoại không hợp lệ!";
    }

    if (!in_array($gender, ['Nam', 'Nữ'], true)) {
        $errors[] = "Giới tính không hợp lệ!";
    }

    // Nếu không có lỗi thì cập nhật
    if (empty($errors)) {
        try {
            $result = $dao->update(
                $id,
                $student_code,
                $full_name,
                $phone,
                $gender
            );

            if ($result) {
                header("Location: student_index.php");
                exit;
            } else {
                $errors[] = "Cập nhật sinh viên thất bại!";
            }

        } catch (mysqli_sql_exception $e) {
            $errors[] = "Lỗi cập nhật dữ liệu!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sinh viên</title>
</head>
<body>

<h2>CẬP NHẬT SINH VIÊN</h2>

<!-- Hiển thị lỗi -->
<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Form cập nhật -->
<form method="POST">

    <label>Mã sinh viên:</label><br>
    <input
        type="text"
        name="studentcode"
        value="<?= htmlspecialchars($student_code) ?>"
    >
    <br><br>

    <label>Họ tên:</label><br>
    <input
        type="text"
        name="fullname"
        value="<?= htmlspecialchars($full_name) ?>"
    >
    <br><br>

    <label>Số điện thoại:</label><br>
    <input
        type="text"
        name="phone"
        value="<?= htmlspecialchars($phone) ?>"
    >
    <br><br>

    <label>Giới tính:</label><br>
    <select name="gender">
        <option value="Nam"
            <?= $gender === 'Nam' ? 'selected' : '' ?>>
            Nam
        </option>

        <option value="Nữ"
            <?= $gender === 'Nữ' ? 'selected' : '' ?>>
            Nữ
        </option>
    </select>
    <br><br>

    <button type="submit">Cập nhật</button>

    <a href="student_index.php">Quay lại</a>

</form>

</body>
</html>
