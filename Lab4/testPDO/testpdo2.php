<?php
$database = __DIR__ . "/data/student_db.sqlite";
$conn = null;
$stmt = null;

try {
    // Khởi tạo kết nối SQLite
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối SQLite thành công!<br>";

    // Truy vấn dữ liệu
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);

    // Đọc và hiển thị dữ liệu dưới dạng mảng kết hợp
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($students);
    echo "</pre>";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    // Giải phóng Statement và đóng kết nối
    $stmt = null;
    $conn = null;
}
?>