
<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$dao = new StudentDAO();

$errors = [];

// Giá trị mặc định
$student_code = '';
$full_name = '';
$phone = '';
$gender = 'Nam';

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

    // Nếu không có lỗi thì thêm sinh viên
    if (empty($errors)) {
        try {
            $result = $dao->add(
                $student_code,
                $full_name,
                $phone,
                $gender
            );

            if ($result) {
                header("Location: student_index.php");
                exit;
            } else {
                $errors[] = "Thêm sinh viên thất bại!";
            }

        } catch (mysqli_sql_exception $e) {
            $errors[] = "Lỗi thêm dữ liệu! Có thể mã sinh viên đã tồn tại.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>

<h2>THÊM SINH VIÊN</h2>

<!-- Hiển thị lỗi -->
<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Form thêm sinh viên -->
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

    <button type="submit">Thêm sinh viên</button>

    <a href="student_index.php">Quay lại</a>

</form>

</body>
</html>
