<?php
sleep(1);
header("Content-Type: application/json; charset=UTF-8");

if (
    !isset($_SERVER['HTTP_X_REQUESTED_WITH']) ||
    $_SERVER['HTTP_X_REQUESTED_WITH'] !== 'XMLHttpRequest'
) {
    echo json_encode([
        "news" => [],
        "error" => "Yêu cầu không hợp lệ"
    ]);
    exit;
}

$conn = new mysqli("localhost", "root", "", "web_db");

if ($conn->connect_error) {
    echo json_encode([
        "news" => [],
        "error" => "Kết nối database thất bại"
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";
$category = isset($_GET['category']) ? trim($_GET['category']) : "";
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5;

$sql = "SELECT id, title, summary, category, created_at 
        FROM news 
        WHERE 1=1";

$params = [];
$types = "";

if ($keyword !== "") {
    $sql .= " AND (title LIKE ? OR summary LIKE ? OR content LIKE ?)";
    $search = "%" . $keyword . "%";
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $types .= "sss";
}

if ($category !== "") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();

$news = [];

while ($row = $result->fetch_assoc()) {
    $news[] = $row;
}

echo json_encode([
    "news" => $news
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>