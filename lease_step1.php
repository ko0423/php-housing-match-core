<?php
// 1. 資料庫連線設定 (依據你的 phpMyAdmin 資訊)
$host = "localhost";
$user = "root";
$pass = ""; // 若有密碼請填入
$dbname = "member_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("資料庫連線失敗: " . $conn->connect_error);
}

// 2. 撈取房源資料 (請替換為你的實際資料表名稱與欄位)
$sql = "SELECT id, house_name FROM houses"; // 若尚未建表，程式仍會顯示卡片版面
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>住宅租賃契約書</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding-top: 60px;
        }

        .container {
            background: #ffffff;
            width: 90%;
            max-width: 800px;
            padding: 35px 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 24px;
        }

        .step-box {
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            padding: 20px;
            background-color: #fafafa;
        }

        .step-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
        }

        .custom-select {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            color: #4b5563;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .custom-select:focus {
            border-color: #3b82f6;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1 class="title">住宅租賃契約書</h1>

        <div class="step-box">
            <label class="step-label" for="house-select">步驟 1：請先選擇要簽約的房源</label>
            <select class="custom-select" id="house-select" name="house_id">
                <option value="" disabled selected>-- 點擊展開可簽約列表 --</option>
                <?php 
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['house_name']) . "</option>";
                    }
                } else {
                    // 預設展示選項（無資料庫時預覽用）
                    echo "<option value='1'>台北市大安區光復南路套房 A 室</option>";
                    echo "<option value='2'>新北市板橋區文化路二段兩房一廳</option>";
                }
                ?>
            </select>
        </div>
    </div>

</body>
</html>
<?php $conn->close(); ?>