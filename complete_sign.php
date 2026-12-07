<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
if ($conn->connect_error) { die("資料庫連線失敗: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: econtract.php");
    exit;
}

$contract_id = intval($_POST['contract_id'] ?? 0);
$t_sig_data  = $_POST['t_sig_data'] ?? '';

if ($contract_id <= 0 || empty($t_sig_data)) {
    echo "<script>alert('簽署資料不完整，請重新簽名！'); history.back();</script>";
    exit;
}

// 更新契約狀態為 1（正式生效）、寫入承租人簽名圖檔與簽署時間
$stmt = $conn->prepare("UPDATE e_contracts SET t_signature = ?, status = 1, signed_at = NOW() WHERE id = ?");
$stmt->bind_param("si", $t_sig_data, $contract_id);

if ($stmt->execute()) {
    echo "<script>
            alert('🎉 恭喜！電子契約已完成雙方簽署並正式生效！');
            window.location.href = 'econtract.php?id=" . $contract_id . "';
          </script>";
} else {
    echo "簽署更新失敗：" . $stmt->error;
}
?>