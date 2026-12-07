<?php
// register_save.php - 完整寫入與轉址版本

session_start();
require_once 'config.php'; 

// === 頁面絕對導向設定 ===
$BASE_URL = ((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http") . "://" . $_SERVER["HTTP_HOST"] . rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/"; // 依目前網址自動產生（保留 port 與資料夾名稱）
$register_url = $BASE_URL . 'register.php'; 
$login_url = $BASE_URL . 'login.php';       
// ====================

function redirect_error($message) {
    global $register_url;
    header("Location: {$register_url}?status=fail&message=" . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$register_url}");
    exit;
}

$name           = trim($_POST['name'] ?? '');
$email          = trim($_POST['email'] ?? '');
$confirm_email  = trim($_POST['confirm_email'] ?? '');
$password       = $_POST['password'] ?? ''; 
$confirm_pwd    = $_POST['confirm_password'] ?? ''; 
$birthday       = trim($_POST['birthday'] ?? '');
$gender         = trim($_POST['gender'] ?? '');
$city           = trim($_POST['city'] ?? '');
$captcha_input  = trim($_POST['captcha'] ?? ''); 

$session_captcha = $_SESSION['captcha_code'] ?? null;
unset($_SESSION['captcha_code']); 

if (empty($session_captcha)) {
    redirect_error("驗證碼已過期或無效，請重新整理頁面。");
}
if (strcasecmp($captcha_input, $session_captcha) !== 0) {
    redirect_error("驗證碼輸入錯誤！請重新輸入。");
}

if (empty($name) || empty($email) || empty($password)) {
    redirect_error("姓名、Email 與密碼為必填欄位。");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_error("Email 格式不正確。");
}

if (!empty($confirm_email) && $email !== $confirm_email) {
    redirect_error("兩次輸入的 Email 不相符。");
}

if (!empty($confirm_pwd) && $password !== $confirm_pwd) {
    redirect_error("兩次輸入的密碼不一致。");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $pdo = getDbConnection(); 
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        redirect_error("此 Email 帳號已被註冊。請直接登入。");
    }
    
    $sql = "INSERT INTO users (
        name, email, password, birthday, gender, city, created_at
    ) VALUES (
        :name, :email, :password, :birthday, :gender, :city, NOW()
    )";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'      => $name,
        ':email'     => $email,
        ':password'  => $hashed_password,
        ':birthday'  => !empty($birthday) ? $birthday : null,
        ':gender'    => !empty($gender) ? $gender : null,
        ':city'      => !empty($city) ? $city : null,
    ]);
    
    header("Location: {$login_url}?status=success&message=" . urlencode("✅ 帳號註冊成功！請使用新帳號登入。"));
    exit;

} catch (PDOException $e) {
    error_log("Registration SQL Error: " . $e->getMessage());
    redirect_error("註冊失敗：資料庫寫入錯誤 (" . $e->getMessage() . ")");
}
?>
