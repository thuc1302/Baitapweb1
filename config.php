<?php
$servername = "localhost";
$username = "root";   // mặc định XAMPP
$password = "";       // thường để trống
$dbname = "banhang";  // tên CSDL của bạn

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
