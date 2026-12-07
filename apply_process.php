<?php

// ==========================================
// 1. 資料庫連線
// ==========================================

// 請把「你的資料庫名稱」改成你們自己的資料庫名稱
$host = "localhost";
$username = "root";
$password = "";
$dbname = "rental_system";

$conn = new mysqli($host, $username, $password, $dbname);

// 檢查資料庫是否連線成功
if ($conn->connect_error) {
    die("資料庫連線失敗：" . $conn->connect_error);
}

// 使用 UTF-8
$conn->set_charset("utf8mb4");


// ==========================================
// 2. 確認是不是由表單送出的資料
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("錯誤：無效的請求方式！");
}


// ==========================================
// 3. 接收表單資料
// ==========================================

$house_id = $_POST['house_id'] ?? '';

$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$birthday = $_POST['birthday'] ?? '';
$id_number = $_POST['id_number'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';

$job = $_POST['job'] ?? '';
$company = $_POST['company'] ?? '';
$income = $_POST['income'] ?? '';
$guarantor = $_POST['guarantor'] ?? '';

$start_date = $_POST['start_date'] ?? '';
$rent_period = $_POST['rent_period'] ?? '';
$people = $_POST['people'] ?? 1;
$pet = $_POST['pet'] ?? '';
$cook = $_POST['cook'] ?? '';

$note = $_POST['note'] ?? '';


// ==========================================
// 4. 基本資料檢查
// ==========================================

if (empty($name)) {
    die("錯誤：請填寫姓名！");
}

if (empty($phone)) {
    die("錯誤：請填寫聯絡電話！");
}

if (empty($house_id)) {
    die("錯誤：找不到房屋編號！");
}


// ==========================================
// 5. 寫入資料庫
// ==========================================

$sql = "INSERT INTO rental_applications
(
    house_id,
    name,
    gender,
    birthday,
    id_number,
    phone,
    email,
    job,
    company,
    income,
    guarantor,
    start_date,
    rent_period,
    people,
    pet,
    cook,
    note
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


// 建立 SQL
$stmt = $conn->prepare($sql);


// 檢查 SQL
if (!$stmt) {
    die("SQL 建立失敗：<br>" . $conn->error);
}


// ==========================================
// 6. 綁定資料
// ==========================================

// 一共有 17 個欄位
$stmt->bind_param(
    "issssssssssssisss",
    $house_id,
    $name,
    $gender,
    $birthday,
    $id_number,
    $phone,
    $email,
    $job,
    $company,
    $income,
    $guarantor,
    $start_date,
    $rent_period,
    $people,
    $pet,
    $cook,
    $note
);


// ==========================================
// 7. 執行 SQL
// ==========================================

if ($stmt->execute()) {

    // 取得剛剛新增的申請編號
    $application_id = $stmt->insert_id;

    ?>

    <!DOCTYPE html>
    <html lang="zh-Hant">

    <head>

        <meta charset="UTF-8">

        <title>租屋申請成功</title>

        <style>

            body {
                font-family: "Microsoft JhengHei", sans-serif;
                background-color: #f4f7f6;
                margin: 0;
                padding: 30px;
                color: #333;
            }

            .success-box {
                max-width: 600px;
                margin: 100px auto;
                background: #fff;
                padding: 50px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            }

            .success-icon {
                font-size: 60px;
                margin-bottom: 20px;
            }

            h2 {
                font-size: 26px;
                margin-bottom: 15px;
            }

            p {
                color: #666;
                line-height: 1.8;
            }

            .application-id {
                display: inline-block;
                margin: 20px 0;
                padding: 14px 25px;
                background: #fff3ee;
                color: #ff7f50;
                border-radius: 8px;
                font-size: 18px;
                font-weight: bold;
            }

            .btn {
                display: inline-block;
                margin-top: 20px;
                padding: 14px 30px;
                background: #ff7f50;
                color: #fff;
                text-decoration: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: bold;
            }

            .btn:hover {
                background: #ff6633;
            }

        </style>

    </head>

    <body>
<?php include __DIR__ . '/nav.php'; ?>

        <div class="success-box">

            <div class="success-icon">
                ✅
            </div>

            <h2>
                租屋申請提交成功！
            </h2>

            <p>
                您的租屋申請資料已成功存入系統。
            </p>

            <div class="application-id">
                申請編號：<?php echo $application_id; ?>
            </div>

            <p>
                管理人員將會審核您的申請資料，<br>
                請耐心等待後續通知。
            </p>

        </div>

    </body>

    </html>

    <?php

} else {

    // 如果寫入失敗
    echo "<h2>資料儲存失敗！</h2>";
    echo "<p>錯誤訊息：</p>";
    echo "<p>" . $stmt->error . "</p>";

}


// ==========================================
// 8. 關閉資料庫
// ==========================================

$stmt->close();
$conn->close();

?>
```
