<?php
session_start();
require_once 'config.php'; 

// --- 引入 PHPMailer (使用絕對路徑與多重路徑檢測) ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$base_path = null;
$loaded = false;

// 1. 嘗試常見的 Composer 路徑 (vendor/phpmailer/phpmailer/src/)
$paths_to_check = [
    __DIR__ . '/PHPMailer/src/',       // 手動安裝路徑
    __DIR__ . '/PHPMailer-master/src/', // 直接解壓縮的資料夾名稱
    __DIR__ . '/vendor/phpmailer/phpmailer/src/', // Composer 標準路徑
];

foreach ($paths_to_check as $path) {
    if (file_exists($path . 'Exception.php')) {
        $base_path = $path;
        $loaded = true;
        break;
    }
}

if ($loaded) {
    // 成功找到路徑後，引入核心檔案
    require $base_path . 'Exception.php'; 
    require $base_path . 'PHPMailer.php';
    require $base_path . 'SMTP.php';
} else {
    die("❌ 致命錯誤：找不到 PHPMailer 函式庫。請確認 PHPMailer 位於：/PHPMailer/src/ 或 /vendor/...");
}

// --- 錯誤處理函數 ---
function redirectWithError($message) {
	header("Location: forget_pw.php?status=error&message=" . urlencode($message));
	exit();
}

// 獲取輸入
$email = trim($_POST['email'] ?? '');

// --- 1. 基本檢查 ---
if (empty($email)) {
    redirectWithError("請輸入您的 Email。");
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        redirectWithError("找不到此 Email 帳號。");
    }

    $user_id = $user['id'];
    $token = bin2hex(random_bytes(32)); 

    $pdo->prepare("DELETE FROM password_resets WHERE user_id = :user_id")->execute([':user_id' => $user_id]);

    $sql = "INSERT INTO password_resets (user_id, token, expires, created_at) 
            VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())";
    $pdo->prepare($sql)->execute([':user_id' => $user_id, ':token' => $token]);

    $mail = new PHPMailer(true);
    // ... SMTP 設定保持不變 ...

    // ⭐ 關鍵：確保路徑為 project[cite: 2]
    $reset_link = ((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http") . "://" . $_SERVER["HTTP_HOST"] . rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/" . 'reset_pw.php?token=' . $token; 

    $mail->isHTML(true);
    $mail->Subject = '重設您的會員密碼';
    $mail->Body = "<h3>密碼重設請求</h3><p>請點擊下方連結：</p><p><a href='{$reset_link}'>重設密碼</a></p>";

    $mail->send();
    header("Location: forget_pw.php?status=success&message=" . urlencode("重設連結已發送。"));
    exit();
} catch (Exception $e) {
    redirectWithError("發送失敗: " . $e->getMessage());
}