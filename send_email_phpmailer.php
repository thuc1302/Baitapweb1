<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Nạp thư viện PHPMailer (đặt thư mục phpmailer/ cạnh file này)
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Kết nối CSDL
include 'config.php';

// Lấy danh sách email
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if (!$result) {
    die("Lỗi truy vấn SQL: " . $conn->error);
}

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $email = $row['email'];
        $name = $row['name'];

        // Tạo mailer mới
        $mail = new PHPMailer(true);
        try {
            // Cấu hình SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            // 🔐 Gmail bạn dùng để gửi
            $mail->Username = 'youremail@gmail.com';
            $mail->Password = 'your_app_password'; // dùng app password, không dùng mật khẩu Gmail thật

            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Gửi từ
            $mail->setFrom('youremail@gmail.com', 'Quản lý Bán hàng');
            $mail->addAddress($email, $name);

            // Nội dung
            $mail->isHTML(true);
            $mail->Subject = 'Thông báo từ cửa hàng';
            $mail->Body    = "Xin chào <b>$name</b>,<br>Đây là email gửi thử nghiệm tự động từ hệ thống.";

            // Gửi
            $mail->send();
            echo "✅ Đã gửi email cho $name ($email)<br>";
        } catch (Exception $e) {
            echo "❌ Lỗi gửi mail đến $email: {$mail->ErrorInfo}<br>";
        }
    }
} else {
    echo "Không có người dùng nào.";
}
?>
