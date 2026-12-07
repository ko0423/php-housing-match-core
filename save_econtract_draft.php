<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
if ($conn->connect_error) { die("資料庫連線失敗: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create_econtract.php");
    exit;
}

$house_id         = intval($_POST['house_id'] ?? 0);
$house_address    = trim($_POST['house_address'] ?? '');
$application_id   = intval($_POST['application_id'] ?? 0);
$start_date       = $_POST['start_date'] ?? '';
$end_date         = $_POST['end_date'] ?? '';
$rent_amount      = intval($_POST['rent_amount'] ?? 0);
$deposit_amount   = intval($_POST['deposit_amount'] ?? 0);
$fees_detail      = trim($_POST['fees_detail'] ?? '');
$special_terms    = trim($_POST['special_terms'] ?? '');
$landlord_name    = trim($_POST['landlord_name'] ?? '');
$landlord_phone   = trim($_POST['landlord_phone'] ?? '');
$landlord_address = trim($_POST['landlord_address'] ?? '');
$l_signature      = $_POST['l_sig_data'] ?? '';

// 若 houses 表原本 address 為空，順便幫它補上地址
if ($house_id > 0 && $house_address !== '') {
    $upd = $conn->prepare("UPDATE houses SET address = ? WHERE id = ? AND (address IS NULL OR address = '')");
    $upd->bind_param("si", $house_address, $house_id);
    $upd->execute();
}

// 寫入 e_contracts（tenant_id 對應 rental_applications 的 application_id，status = 0 代表待租客簽署）
$sql = "INSERT INTO e_contracts 
        (house_id, tenant_id, landlord_name, landlord_phone, landlord_address, start_date, end_date, rent_amount, deposit_amount, fees_detail, special_terms, l_signature, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "iisssssiisss",
    $house_id,
    $application_id,
    $landlord_name,
    $landlord_phone,
    $landlord_address,
    $start_date,
    $end_date,
    $rent_amount,
    $deposit_amount,
    $fees_detail,
    $special_terms,
    $l_signature
);

if ($stmt->execute()) {
    $new_contract_id = $stmt->insert_id;
    echo "<script>
            alert('電子契約制訂完成！已傳送給承租人確認。');
            window.location.href = 'index_live.php';
          </script>";
} else {
    echo "儲存失敗：" . $stmt->error;
}
?>