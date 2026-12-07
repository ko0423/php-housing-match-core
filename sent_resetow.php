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
    __DIR__ . '/PHPMailer/src/',       // 您的手動安裝路徑
    __DIR__ . '/PHPMailer-master/src/', // 許多人直接解壓縮的資料夾名稱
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
    // 如果所有常見路徑都找不到，直接拋出錯誤
    die("❌ 致命錯誤：找不到 PHPMailer 函式庫。請確認 PHPMailer 位於：/PHPMailer/src/ 或 /vendor/...");
}


// --- 錯誤處理函數 ---
function redirectWithError($message) {
    header("Location: forgot_pw.php?status=error&message=" . urlencode($message));
    exit();
}

// 獲取輸入
$email = trim($_POST['email'] ?? '');

// --- 1. 基本檢查 ---
if (empty($email)) {
    redirectWithError("請輸入您的 Email。");
}

// --- 2. 資料庫檢查 Email ---
try {
    $pdo = getDbConnection(); 
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user) {
    redirectWithError("找不到此 Email 帳號");
}

$user_id = $user['id'];

    // --- 3. 生成重設 Token 並寫入資料庫 ---
    $token = bin2hex(random_bytes(32)); 
    
    $deleteStmt = $pdo->prepare("DELETE FROM password_resets WHERE user_id = :user_id");$deleteStmt->execute([':user_id' => $user_id]);

    $sql = "INSERT INTO password_resets (user_id, token, expires, created_at)
        VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())";
		$insertStmt = $pdo->prepare($sql);
		$insertStmt->execute([
    ':user_id' => $user_id,
    ':token' => $token
]);

    // --- 4. 發送郵件 (Gmail 設定) ---
    $mail = new PHPMailer(true); 
    
    // 伺服器設定 (請務必修改為您的資訊)
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';                     
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = '';             // 請在本機填入寄件用 Gmail
    $mail->Password   = '';               // 請在本機填入 16 位數應用程式密碼（勿提交）
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
    $mail->Port       = 465;                                    

    // 收件人與內容
    $mail->setFrom('no-reply@yourdomain.com', '會員系統通知'); 
    $mail->addAddress($email);                                  
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';                                   
    $mail->Subject = '重設您的會員密碼';
    
    // 重設連結
$reset_link = ((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http") . "://" . $_SERVER["HTTP_HOST"] . rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/" . 'reset_pw.php?token=' . $token;

    $mail->Body = "
        <h3>密碼重設請求</h3>
        <p>請點擊下方連結重設密碼 (連結有效期限為 1 小時)：</p>
        <p><a href='{$reset_link}' style='background-color: #ee782e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>重設密碼</a></p>
        <p>或者複製連結：{$reset_link}</p>
    ";

    $mail->send();

    // 成功導向
    header("Location: forgot_pw.php?status=success&message=" . urlencode("重設連結已發送到 {$email}，請前往信箱收信。"));
    exit();

} catch (Exception $e) {
    // 處理郵件錯誤
    $error_msg = "郵件發送失敗。請檢查您的 Gmail 應用程式密碼是否正確，或 PHPMailer 路徑是否正確。錯誤: " . $e->getMessage();
    redirectWithError($error_msg);
} catch (PDOException $e) {
    // 處理資料庫錯誤
    redirectWithError("資料庫錯誤，無法建立重設請求。");
}
?>
