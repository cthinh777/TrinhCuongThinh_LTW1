<?php
include_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";
$students = [
    new student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new student("SV002", "Trần Thị B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new student("SV004", "Phạm Thị D", "Nữ", 2006, 6.5, 7.5, 8.0),
    new student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8.0, 8.5),
    new student("SV005", "Hoàng Văn E", "Nam", 2005, 8.0, 8.5, 9.0),
    new student("SV006", "Nguyễn Thị F", "Nữ", 2004, 7.0, 8.0, 8.5),
    new student("SV007", "Đỗ Văn G", "Nam", 2006, 9.0, 9.5, 8.0),
    new student("SV008", "Vũ Thị H", "Nữ", 2005, 8.5, 7.5, 9.0),
    new student("SV009", "Bùi Văn I", "Nam", 2004, 6.0, 7.0, 8.0),
    new student("SV010", "Đặng Thị K", "Nữ", 2006, 9.5, 9.0, 9.5)
];
?>

<main class="container my-5">
    <section class="mb-5">

        <h3 class="mb-3">Danh sách sinh viên</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng điểm</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>

            </table>
        </div>

    </section>
</main>

<?php
include_once __DIR__ . "/includes/footer.php";
?>