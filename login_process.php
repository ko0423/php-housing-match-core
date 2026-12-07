<?php
// 1. 啟動 Session
session_start();

// 2. 引入資料庫連線檔案
require_once 'config.php'; 

// === 頁面絕對導向設定（避免丟失 8080 port 造成 404） ===
$BASE_URL = ((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http") . "://" . $_SERVER["HTTP_HOST"] . rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/"; // 依目前網址自動產生（保留 port 與資料夾名稱）
$login_page = $BASE_URL . 'index.php';
$success_redirect_url = $BASE_URL . 'feature_option.php'; 
// ====================

// 錯誤處理函數
function redirectWithError($message) {
    global $login_page;
    header("Location: {$login_page}?status=error&message=" . urlencode($message));
    exit();
}

// 檢查是否為 POST 請求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$login_page}");
    exit;
}

// 3. 獲取表單資料
$account = trim($_POST['account'] ?? '');
$password_input = $_POST['password'] ?? '';
$captcha_input = trim($_POST['captcha'] ?? '');

// --- 1. 管理者驗證 ---
if ($account === 'admin' && $password_input === 'Admin666') {
    $_SESSION['logged_in'] = true;
    $_SESSION['user_type'] = 'admin';
    header("Location: {$BASE_URL}admin.php?status=success&message=" . urlencode("管理員登入成功！"));
    exit();
}

// --- 2. 驗證碼檢查 ---
$session_captcha = $_SESSION['captcha_code'] ?? null;
unset($_SESSION['captcha_code']); // 清除驗證碼

if (empty($captcha_input) || empty($session_captcha) || strcasecmp($captcha_input, $session_captcha) !== 0) {
    redirectWithError("驗證碼錯誤或已過期，請重新輸入。");
}

// --- 3. 資料庫驗證 ---
try {
    $pdo = getDbConnection(); 
    
    // 查詢使用者
    $stmt = $pdo->prepare("SELECT id, password, email FROM users WHERE email = :email");
    $stmt->execute([':email' => $account]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // 驗證密碼 (使用 password_verify)
        if (password_verify($password_input, $user['password'])) {
            
            // 登入成功，設定 Session
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            
            // 導向 feature_option.php
            header("Location: {$success_redirect_url}");
            exit();

        } else {
            redirectWithError("帳號或密碼錯誤。");
        }
    } else {
        redirectWithError("帳號或密碼錯誤。");
    }

} catch (PDOException $e) {
    error_log("Login Error: " . $e->getMessage());
    redirectWithError("系統錯誤，請稍後再試。");
}
?>
