<?php
session_start();
// 建立資料庫連線
$conn = new mysqli('localhost', 'root', '', 'rental_system');
$conn->set_charset("utf8mb4");

// 統計房東待審核的繳費筆數
// （若資料表尚未建立也不讓整個功能選單掛掉，只是不顯示待處理數字）
$pending_count = 0;
try {
    $count_res = $conn->query("SELECT COUNT(*) as total FROM rent_payments WHERE status = 'pending'");
    if ($count_res) {
        $row = $count_res->fetch_assoc();
        $pending_count = $row['total'];
    }
} catch (mysqli_sql_exception $e) {
    $pending_count = 0;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<title>住 ─ 功能選擇</title>
<style>
body { font-family: "Microsoft JhengHei", sans-serif; background-color: #f8f9fa; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px 0; }
.container { width: 100%; max-width: 500px; background: #ffffff; padding: 40px 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
h1 { font-size: 22px; color: #333333; margin-bottom: 20px; font-weight: 600; }
.role-section { text-align: left; margin-top: 25px; margin-bottom: 10px; }
.role-label { font-size: 14px; font-weight: bold; color: #666; padding-left: 8px; border-left: 4px solid #ced4da; }
.landlord-label { color: #ff7f50; border-left-color: #ff7f50; }
.tenant-label { color: #007bff; border-left-color: #007bff; }
.btn { display: block; width: 100%; padding: 14px; margin: 10px 0; font-size: 16px; color: #333333; background-color: #e9ecef; border: 1px solid #ced4da; border-radius: 6px; cursor: pointer; transition: all 0.2s ease; text-align: center; text-decoration: none; box-sizing: border-box; }
.btn:hover { background-color: #dee2e6; border-color: #adb5bd; }
.badge { background-color: #ff4d4f; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; margin-left: 5px; }
</style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <h1>住 ─ 功能選擇</h1>

    <div class="role-section">
        <div class="role-label landlord-label">出租人 (房東) 功能</div>
        <button class="btn" onclick="location.href='upload.php'">上傳房源</button>
        <button class="btn" onclick="location.href='create_econtract.php'">制訂電子契約</button>
        
        <button class="btn" onclick="location.href='landlord_payments.php'">
            審核租金繳費 
            <?php if($pending_count > 0): ?>
                <span class="badge"><?php echo $pending_count; ?> 筆待處理</span>
            <?php endif; ?>
        </button>
    </div>

    <div class="role-section">
        <div class="role-label tenant-label">承租人 (房客) 功能</div>
        <button class="btn" onclick="location.href='search.php'">房源決策分析查詢</button>
        <button class="btn" onclick="location.href='map.php'">查看生活圈與地圖</button>
        <button class="btn" onclick="location.href='environment.php'">評估居住環境便利性</button>
        <button class="btn" onclick="location.href='apply.php'">申請租屋</button>
        <button class="btn" onclick="location.href='econtract.php'">確認電子簽約</button>
        <button class="btn" onclick="location.href='payment.php'">查看租期與繳費提醒</button>
        <button class="btn" onclick="location.href='history.php'">查詢歷屆租屋資訊</button>
        <button class="btn" onclick="location.href='review.php'">撰寫評價與續租建議</button>
    </div>

</div>

</body>
</html>
