<?php
sleep(1);

if (isset($_GET['category'])) {
    $category = $_GET['category'];

    if ($category == "tintuc") {
        echo "<h3>Tin tức</h3>";
        echo "<p>Đây là nội dung mới nhất trong ngày. Các tin tức được cập nhật liên tục.</p>";
    } 
    elseif ($category == "thethao") {
        echo "<h3>Thể thao</h3>";
        echo "<p>Cập nhật các thông tin thể thao mới nhất về bóng đá, bóng chuyền và các giải đấu.</p>";
    } 
    elseif ($category == "congnghe") {
        echo "<h3>Công nghệ</h3>";
        echo "<p>Tổng hợp các xu hướng công nghệ mới như AI, lập trình web và thiết bị thông minh.</p>";
    } 
    else {
        echo "<p>Danh mục không hợp lệ.</p>";
    }
} else {
    echo "<p>Không có dữ liệu được gửi lên.</p>";
}
?>