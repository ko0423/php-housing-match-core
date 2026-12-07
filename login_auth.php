<?php
// login_auth.php - 登入驗證處理 (加入數字驗證碼檢查)

session_start();
require_once 'config.php'; 

// === 頁面導向設定 ===
$login_url = 'login.php'; 
// 🚨 修正：登入成功後導向一般會員頁面，例如首頁
$success_redirect_url = 'index.php'; 
$PASSWORD_COLUMN = 'password'; // 🚨 請確認您的密碼欄位名稱是否為此！
// ====================

// 錯誤導向函數
function redirect_error($message) {
    global $login_url;
    header("Location: {$login_url}?status=fail&message=" . urlencode($message));
    exit;
}

// 檢查是否為 POST 請求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$login_url}");
    exit;
}

$input = $_POST;
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? ''; 
$captcha_input = trim($input['captcha'] ?? ''); 

// ===========================================
// 步驟 1: 驗證碼檢查邏輯
// ===========================================
$session_captcha = $_SESSION['captcha_code'] ?? null;
unset($_SESSION['captcha_code']); // 檢查後立即清除

if (empty($session_captcha)) {
    redirect_error("驗證碼已過期，請重新整理頁面。");
}
if ($captcha_input !== $session_captcha) {
    redirect_error("驗證碼輸入錯誤！");
}
// 驗證碼檢查結束
// ===========================================


// 步驟 2: 基礎數據檢查
if (empty($email) || empty($password)) {
    redirect_error("Email 和密碼必須填寫。");
}

try {
    $pdo = getDbConnection();
    
    // 步驟 3: 查詢用戶資料
    $stmt = $pdo->prepare("SELECT id, email, {$PASSWORD_COLUMN}, name FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        redirect_error("此 Email 尚未註冊或輸入錯誤！");
    }
    
    // 步驟 4: 驗證密碼
    if (password_verify($password, $user[$PASSWORD_COLUMN])) {
        
        // 密碼驗證成功
        
        // 步驟 5: 設置 Session 紀錄登入狀態
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'] ?? '用戶';
        
        // 步驟 6: 導向會員頁面 (非管理員頁面)
        header("Location: {$success_redirect_url}");
        exit;
        
    } else {
        // 密碼錯誤
        redirect_error("密碼輸入錯誤！");
    }

} catch (PDOException $e) {
    // 捕獲資料庫錯誤
    error_log("Login SQL Error: " . $e->getMessage());
    redirect_error("登入失敗：系統錯誤，請聯繫管理員。");
}
?>
