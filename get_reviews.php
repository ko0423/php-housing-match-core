<?php
// get_reviews.php
header('Content-Type: application/json');

// --- 1. 資料庫連線設定 (統一連向 rental_system) ---
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "rental_system"; // 修正點：必須與 review.php 存入的資料庫一致

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["error" => "連線失敗: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");

// --- 2. 獲取前端傳過來的房子 ID ---
$house_id = isset($_GET['house_id']) ? intval($_GET['house_id']) : 0;

// --- 3. 從資料庫撈取該房子的所有評論 ---
// 使用 DATE_FORMAT 讓時間顯示更美觀
$sql = "SELECT user_name, comment, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_at 
        FROM reviews 
        WHERE house_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("i", $house_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $reviews = [];
    while($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }

    // 將結果轉成 JSON 格式吐給前端 JavaScript
    echo json_encode($reviews);
    $stmt->close();
} else {
    echo json_encode(["error" => "SQL 準備失敗: " . $conn->error]);
}

$conn->close();
?>