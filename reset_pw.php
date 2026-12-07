<?php
session_start();
include("config.php"); 

// 1. 取得網址列的 token
$token = trim($_GET['token'] ?? '');

if (!$token) {
    die("連結無效：缺少驗證碼 (Token)。");
}

/* =========================
   取得 token 對應資料
   ========================= */
$stmt = $conn->prepare("SELECT user_id, expires FROM password_resets WHERE token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result(); 

if ($stmt->num_rows === 0) {
    die("連結無效：找不到此驗證碼。");
}

$stmt->bind_result($user_id, $expires);
$stmt->fetch();
$stmt->close();

/* =========================
   驗證 token 是否過期 (修正為 Datetime 比對)
   ========================= */
// 使用 strtotime 將資料庫的 '2026-05-05 ...' 轉為數字進行比對[cite: 4]
if (strtotime($expires) < time()) {
    die("連結已過期，請重新申請重設密碼。");
}

$errors = [];
$success = false;

/* =========================
   表單提交處理
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        $errors[] = "密碼與確認密碼不一致";
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{4,10}$/', $password)) {
        $errors[] = "密碼格式不正確：需 4-10 位，包含大小寫字母與數字";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 更新 users 資料表[cite: 4]
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed_password, $user_id);

        if ($stmt->execute()) {
            // 成功後刪除 Token[cite: 4]
            $stmt2 = $conn->prepare("DELETE FROM password_resets WHERE token=?");
            $stmt2->bind_param("s", $token);
            $stmt2->execute();
            $stmt2->close();
            $success = true;
        } else {
            $errors[] = "資料庫更新失敗";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>重設密碼</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">重設密碼</h2>
            <?php if ($success): ?>
                <div class="alert alert-success mt-3 text-center">
                    🎉 密碼已成功更新！<br>
                    <a href="index.php" class="btn btn-outline-success mt-3">點此登入</a>
                </div>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $err) echo "<li>$err</li>"; ?></ul>
                    </div>
                <?php endif; ?>
                <form method="post" class="mt-3">
                    <div class="mb-3">
                        <label class="form-label">新密碼</label>
                        <input type="password" name="password" class="form-control" required 
                               pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{4,10}$">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">確認新密碼</label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" style="background-color: #ee782e;">更新密碼</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>