<?php
$conn = mysqli_connect("localhost", "root", "", "web_db");

if (isset($_GET['user'])) {
    $user = mysqli_real_escape_string($conn, $_GET['user']);
    $sql = "SELECT * FROM members WHERE user='$user'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo "<span style='color: red;'>Tên đăng nhập đã tồn tại</span>";
    } else {
        echo "<span style='color: green;'>Tên đăng nhập khả dụng</span>";
    }
}
mysqli_close($conn);
?>