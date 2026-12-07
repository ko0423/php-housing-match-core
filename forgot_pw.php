<?php 
session_start(); 

// 處理 URL 傳遞來的訊息 (例如從 sent_resetpw.php 返回的成功或失敗訊息)
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>忘記密碼</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            padding-top: 180px !important;
            background-color: #f8f9fa;
        }

        /* ===== 導覽列樣式（複製自 index.php） ===== */
        .tgo-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .tgo-nav .nav-link {
            text-align: center;
            color: #6c757d;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid transparent;
        }
        .tgo-nav .nav-link.active {
            color: #3187c3;
            font-weight: bold;
            border-bottom: 3px solid #3187c3;
            background-color: transparent;
        }
        .tgo-icon {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .container-box {
            width: 80%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .btn-twhsr-orange {
            background-color: #ee782e;
            border-color: #ee782e;
            color: white;
        }
        .btn-twhsr-orange:hover {
            background-color: #d86820;
            border-color: #d86820;
            color: white;
        }
    </style>
</head>

<body>

<?php
// ⭐ 自動判斷目前頁面
$current = 'forget_pw.php'; 
?>

<!-- 頂部導航欄 (保留您的原始結構) -->
<header class="fixed-top tgo-header shadow-sm">
    <div class="container py-2">

        <div class="d-flex justify-content-end align-items-center mb-3">
            <a href="logout.php" class="btn btn-sm btn-outline-secondary">登出/選單</a>
        </div>

        <!-- ⭐ 導覽列（與 index.php 完全相同） -->
        <nav class="nav nav-tabs tgo-nav">

            <a class="nav-link col text-decoration-none <?= $current=='index.php' ? 'active' : '' ?>" href="index.php">
                <i class="bi bi-box-arrow-in-right tgo-icon <?= $current=='index.php' ? 'text-warning' : '' ?>"></i>
                會員登入
            </a>

            <a class="nav-link col text-decoration-none active" href="forgot_pw.php">
                <i class="bi bi-lock tgo-icon text-warning"></i>
                忘記密碼
            </a>

            <a class="nav-link col text-decoration-none <?= $current=='register.php' ? 'active' : '' ?>" href="register.php">
                <i class="bi bi-person-plus tgo-icon"></i>
                註冊帳號
            </a>

        </nav>
    </div>
</header>

<div class="container d-flex justify-content-center">
    <div class="container-box">

        <h4 class="text-center mb-4 fw-bold">忘記密碼</h4>

        <!-- 訊息顯示區塊 -->
        <?php if (isset($status) && isset($message)): ?>
            <div class="alert alert-<?php echo ($status === 'success') ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars(urldecode($message)); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <!-- 訊息顯示區塊結束 -->

        <form action="sent_resetpw.php" method="post">
            <div class="mb-3">
                <label class="form-label">請輸入您的註冊 Email</label>
                <input type="email" name="email" class="form-control" required
                    oninvalid="this.setCustomValidity('請填寫Email')"
                    oninput="this.setCustomValidity('')">
            </div>

            <!-- 🚨 驗證碼區塊已移除 -->

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-lg btn-twhsr-orange">送出重設連結</button>
            </div>
            <div class="text-center mt-3">
                 <a href="index.php" class="btn btn-link">返回登入</a>
            </div>
        </form>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
