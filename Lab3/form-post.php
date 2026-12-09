
<?php
require __DIR__ . "/includes/header.php";

$fullname   = "";
$age        = "";
$email      = "";
$gender     = "";
$myclass    = "";
$genderText = "";

if (isset($_POST['fullname'])) {
    $fullname = $_POST['fullname'] ?? "";
    $age      = $_POST['age'] ?? "";
    $email    = $_POST['email'] ?? "";
    $gender   = $_POST['gender'] ?? "";
    $myclass  = $_POST['myclass'] ?? "";

    $genderText = ($gender === "1") ? "Nam" :
                  (($gender === "2") ? "Nữ" : "Khác");
}
?>

<main class="flex-fill py-4">
    <div class="container">

        <!-- Form nhập thông tin sinh viên -->
        <section class="mb-5 shadow p-4 mx-auto bg-white rounded"
                 style="max-width: 500px;">

            <h2 class="h4 fw-semibold mb-3">
                Thông tin sinh viên
            </h2>

            <form action="form-post.php" method="post">

                <div class="mb-3">
                    <label for="fullname" class="form-label">
                        Họ và tên
                    </label>
                    <input type="text" class="form-control"
                           id="fullname" name="fullname"
                           value="<?= htmlspecialchars($fullname) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Tuổi</label>
                    <input type="number" class="form-control"
                           id="age" name="age"
                           min="1" max="150"
                           value="<?= htmlspecialchars($age) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control"
                           id="email" name="email"
                           value="<?= htmlspecialchars($email) ?>"
                           required>
                </div>

                <!-- Giới tính -->
                <div class="mb-3">
                    <label class="form-label d-block">
                        Giới tính
                    </label>

                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input"
                               id="gender1" name="gender" value="1"
                               <?= ($gender === "1" || $gender === "") ? "checked" : "" ?>>
                        <label class="form-check-label"
                               for="gender1">Nam</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input"
                               id="gender2" name="gender" value="2"
                               <?= ($gender === "2") ? "checked" : "" ?>>
                        <label class="form-check-label"
                               for="gender2">Nữ</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input"
                               id="gender3" name="gender" value="3"
                               <?= ($gender === "3") ? "checked" : "" ?>>
                        <label class="form-check-label"
                               for="gender3">Khác</label>
                    </div>
                </div>

                <!-- Lớp -->
                <div class="mb-3">
                    <label for="myclass" class="form-label">
                        Lớp
                    </label>

                    <select class="form-select"
                            id="myclass" name="myclass" required>

                        <option value="" disabled
                            <?= ($myclass === "") ? "selected" : "" ?>>
                            -- Chọn lớp --
                        </option>

                        <option value="CNTT1"
                            <?= ($myclass === "CNTT1") ? "selected" : "" ?>>
                            CNTT1
                        </option>

                        <option value="CNTT2"
                            <?= ($myclass === "CNTT2") ? "selected" : "" ?>>
                            CNTT2
                        </option>

                        <option value="KTPM1"
                            <?= ($myclass === "KTPM1") ? "selected" : "" ?>>
                            KTPM1
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary">
                        Gửi
                    </button>

                    <button type="reset" class="btn btn-secondary">
                        Làm lại
                    </button>
                </div>

            </form>
        </section>

        <!-- Hiển thị kết quả bên dưới Form -->
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

            <div class="card mx-auto shadow-sm"
                 style="max-width: 500px;">

                <div class="card-header bg-primary text-white">
                    Thông tin đã nhập
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tbody>

                            <tr>
                                <th style="width: 35%;">Họ và tên</th>
                                <td><?= htmlspecialchars($fullname) ?></td>
                            </tr>

                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($age) ?></td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email) ?></td>
                            </tr>

                            <tr>
                                <th>Giới tính</th>
                                <td><?= htmlspecialchars($genderText) ?></td>
                            </tr>

                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($myclass) ?></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
