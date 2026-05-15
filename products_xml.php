<?php
header("Content-Type: text/xml; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "web_db");

if ($conn->connect_error) {
    die("Ket noi that bai: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$sql = "SELECT id, title, price, created_at 
        FROM products 
        ORDER BY created_at DESC 
        LIMIT 5";

$result = $conn->query($sql);

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
echo "<products>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<product>";
        echo "<id>" . htmlspecialchars($row["id"]) . "</id>";
        echo "<title>" . htmlspecialchars($row["title"]) . "</title>";
        echo "<price>" . htmlspecialchars($row["price"]) . "</price>";
        echo "<created_at>" . htmlspecialchars($row["created_at"]) . "</created_at>";
        echo "</product>";
    }
}

echo "</products>";

$conn->close();
?>