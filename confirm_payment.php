<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
$conn->set_charset("utf8mb4");

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // 將狀態更新為 'paid'
    $stmt = $conn->prepare("UPDATE rent_payments SET status = 'paid' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('入帳成功'); location.href='landlord_payments.php';</script>";
        exit;
    }
    echo "<script>alert('入帳失敗，請稍後再試'); location.href='landlord_payments.php';</script>";
    exit;
}
// 沒有帶 id（例如直接開網址）時回到審核頁，避免出現空白頁
header("Location: landlord_payments.php");
exit;
