<?php
$conn = new mysqli("localhost", "root", "", "web_db");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if (isset($_GET['email'])) {
    $email = trim($_GET['email']);
    $email = htmlspecialchars($email);
    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM members WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<span style="color:orange;">Email đã tồn tại</span>';
    } else {
        echo '<span style="color:green;">Email hợp lệ</span>';
    }
} else {
    echo '<span style="color:red;">Không có email gửi lên</span>';
}

$conn->close();
?>