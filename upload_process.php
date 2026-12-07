<?php
// 1. 啟動錯誤回報，方便除錯
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. 資料庫連線設定 (macOS XAMPP 建議使用 127.0.0.1:3306)
$host = "127.0.0.1:3306"; 
$user = "root";
$pass = "";
$db   = "rental_system"; // 與其他「住」頁面統一使用 rental_system

$conn = new mysqli($host, $user, $pass, $db);

// 檢查連線
if ($conn->connect_error) {
    die("❌ 連線失敗: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// 3. 處理表單提交
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 接收表單原始資料
    $title       = $_POST["title"];
    $address     = $_POST["address"];
    $price       = (int)$_POST["price"]; // 強制轉為整數
    $type        = $_POST["type"];
    $description = $_POST["description"];
    
    // 處理設備與自動評分 (SMART ROC 邏輯)
    $equip_list = !empty($_POST["equip"]) ? $_POST["equip"] : [];
    $equip_string = implode(", ", $equip_list);
    
    // [自動打分 A] 設備分：根據勾選數量，一個設備給 1 分，最高 10 分
    $equip_score = min(count($equip_list), 10);
    
    // [自動打分 B] 交通分：地址包含「車站」給 10 分，否則預設 7 分
    $trans_score = (strpos($address, '車站') !== false) ? 10 : 7;
    
    // [自動打分 C] 學長姐推薦分：預設為 8 分
    $mate_score = 8;

    // 4. 準備 SQL 寫入 (嚴格對應你資料表的欄位順序)
    // 順序：title, address, price, type, description, equipment, trans_score, mate_score, equip_score
    $sql = "INSERT INTO houses (title, address, price, type, description, equipment, trans_score, mate_score, equip_score) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("❌ SQL 預編譯失敗: " . $conn->error);
    }

    // 5. 綁定參數 (s = 字串, i = 整數)
    // 順序必須跟上面的問號一模一樣
    $stmt->bind_param("ssisssiii", 
        $title, 
        $address, 
        $price, 
        $type, 
        $description, 
        $equip_string, 
        $trans_score, 
        $mate_score, 
        $equip_score
    );

    // 6. 輸出網頁結果
    echo "<html><head><meta charset='UTF-8'><title>上傳結果</title>";
    echo "<style>body{font-family:sans-serif; padding:40px; line-height:1.6;} .success{color:green; font-weight:bold;} .btn{display:inline-block; margin-top:20px; padding:10px 20px; background:#ff7f50; color:white; text-decoration:none; border-radius:5px;}</style>";
    echo "</head><body>";
    include __DIR__ . '/nav.php';

    echo "<h2>🎯 房源上傳處理結果</h2>";

    if ($stmt->execute()) {
        echo "<div class='success'>✔ 房源「" . htmlspecialchars($title) . "」已成功上傳並完成自動評分！</div>";
        echo "<hr>";
        echo "<b>SMART 自動計算得分：</b><br>";
        echo "· 租金：$" . number_format($price) . "<br>";
        echo "· 設備分：$equip_score (已勾選 " . count($equip_list) . " 項)<br>";
        echo "· 交通分：$trans_score (根據地址自動判定)<br>";
        echo "· 推薦分：$mate_score (初始預設值)<br>";
        
        echo "<br><a href='search_results.php' class='btn'>前往查看決策分析結果</a>";
    } else {
        echo "<div style='color: red;'>❌ 儲存失敗：" . $stmt->error . "</div>";
    }

    echo "</body></html>";

    $stmt->close();
} else {
    // 不是從表單送出（例如直接開網址）時回到上傳頁，避免出現空白頁
    header("Location: upload.php");
    exit;
}
$conn->close();
?>
