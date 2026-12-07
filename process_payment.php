<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hid = intval($_POST['house_id'] ?? 0);
    // tenant_id 對應合約上的承租人（rental_applications.application_id），沒有時才用登入者 id
    $tid = intval($_POST['tenant_id'] ?? ($_SESSION['user_id'] ?? 0));
    $amt = intval($_POST['amount'] ?? 0);
    $method = ($_POST['pay_method'] ?? '') === 'cash' ? 'cash' : 'transfer';
    $last_five = $method === 'transfer' ? substr(trim($_POST['last_five'] ?? ''), 0, 5) : null;
    $path = null;

    if ($method == 'transfer' && isset($_FILES['proof']) && $_FILES['proof']['error'] == 0) {
        if (!is_dir(__DIR__ . '/uploads')) { mkdir(__DIR__ . '/uploads', 0777, true); }
        $ext  = strtolower(pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION));
        $path = "uploads/" . time() . "_" . bin2hex(random_bytes(4)) . ($ext ? "." . preg_replace('/[^a-z0-9]/', '', $ext) : "");
        move_uploaded_file($_FILES['proof']['tmp_name'], __DIR__ . '/' . $path);
    }

    // 對應資料表：house_id, tenant_id, amount, status, pay_method, account_last_five, proof_img
    $sql = "INSERT INTO rent_payments (house_id, tenant_id, amount, status, pay_method, account_last_five, proof_img)
            VALUES (?, ?, ?, 'pending', ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiisss", $hid, $tid, $amt, $method, $last_five, $path);

    if ($stmt->execute()) {
        echo "<script>alert('已通知房東審核'); location.href='index_live.php';</script>";
        exit;
    }
    echo "<script>alert('送出失敗，請稍後再試'); location.href='payment.php';</script>";
    exit;
}
header("Location: payment.php");
