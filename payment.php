<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
$conn->set_charset("utf8mb4");

$u_id = $_SESSION['user_id'] ?? 0;

// 抓取有效的電子合約資訊
// e_contracts.status：0 = 待簽署、1 = 已簽署（與 econtract.php / complete_sign.php 一致）
// tenant_id 對應 rental_applications.application_id；若登入者沒有對應合約，展示時改顯示最新一份已簽署合約
$sql = "SELECT c.id as cid, c.rent_amount, c.tenant_id, h.title, h.id as hid
        FROM e_contracts c
        JOIN houses h ON c.house_id = h.id
        WHERE c.status = 1
        ORDER BY (c.tenant_id = ?) DESC, c.id DESC
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $u_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (!$res) {
    // 沒有生效合約時不再跳回選單，改在本頁顯示提示，導覽列仍可使用
    $empty_title = '繳費中心';
    $empty_msg   = '目前沒有已生效的租賃合約，完成電子簽約後即可在這裡繳交租金。';
    $empty_link  = 'econtract.php';
    $empty_btn   = '前往確認電子簽約';
    include __DIR__ . '/empty_state.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>繳費中心</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; width: 400px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .price { font-size: 32px; color: #0984e3; text-align: center; margin: 20px 0; font-weight: bold; }
        .method { display: flex; justify-content: space-around; margin: 20px 0; }
        .hidden { display: none; }
        input[type="text"], input[type="file"] { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #0984e3; color: white; border: none; border-radius: 8px; margin-top: 20px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>
<div class="card">
    <h2 style="margin:0;"><?php echo $res['title']; ?></h2>
    <p style="color:gray;">本期應繳金額</p>
    <div class="price">$<?php echo number_format($res['rent_amount']); ?></div>

    <form action="process_payment.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="house_id" value="<?php echo $res['hid']; ?>">
        <input type="hidden" name="amount" value="<?php echo $res['rent_amount']; ?>">
        <input type="hidden" name="tenant_id" value="<?php echo (int)$res['tenant_id']; ?>">

        <div class="method">
            <label><input type="radio" name="pay_method" value="transfer" checked onclick="toggle(true)"> 轉帳</label>
            <label><input type="radio" name="pay_method" value="cash" onclick="toggle(false)"> 現金</label>
        </div>

        <div id="transfer_box">
            <label style="font-size:12px;">帳號末 5 碼</label>
            <input type="text" name="last_five" id="f1" placeholder="請輸入 5 位數字" required>
            <label style="font-size:12px; margin-top:10px; display:block;">上傳截圖</label>
            <input type="file" name="proof" id="f2" accept="image/*" required>
        </div>

        <div id="cash_box" class="hidden" style="color:red; font-size:13px; text-align:center;">
            請聯繫房東進行現金面交
        </div>

        <button type="submit">確認送出支付通知</button>
    </form>
</div>

<script>
function toggle(isTransfer) {
    document.getElementById('transfer_box').classList.toggle('hidden', !isTransfer);
    document.getElementById('cash_box').classList.toggle('hidden', isTransfer);
    document.getElementById('f1').required = isTransfer;
    document.getElementById('f2').required = isTransfer;
}
</script>
</body>
</html>
