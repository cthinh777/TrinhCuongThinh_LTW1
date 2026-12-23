<?php
$host = "localhost";
$port = 3306;
$database = "TrinhCuongThinh_mydb1"; // tên DB
$username = "root";
$password = "";
try {
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
$conn = new PDO($dsn, $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Kết nối MySQL thành công!";
} catch (PDOException $e) {
echo "Kết nối thất bại: " . $e->getMessage();
$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($students);
} catch (PDOException $e) {
echo "Lỗi: " . $e->getMessage();
} catch (PDOException $e) {
echo "Lỗi: " . $e->getMessage();
} finally {
// Giải phóng Statement và đóng kết nối
$stmt = null;
$conn = null;
}
?>