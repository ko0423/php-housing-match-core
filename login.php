<?php
session_start();

// 檢查使用者是否已登入
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // 如果未登入，強制導回登入頁面
    header("Location: index.php?status=error&message=" . urlencode("請先登入才能訪問換物頁面。"));
    exit();
}

$account = $_SESSION['account'] ?? '會員';
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>換物頁面 - 登入成功</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { padding-top: 50px; background-color: #f8f9fa; }
        .container { max-width: 800px; }
    </style>
</head>
<body>

<div class="container text-center">
    
    <?php if ($status === 'success' && $message): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <h4 class="alert-heading">登入成功！</h4>
            <p><?php echo htmlspecialchars($message); ?></p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm p-5">
        <h1>歡迎，<?php echo htmlspecialchars($account); ?>！</h1>
        <p class="lead mt-3">這裡是您的專屬換物頁面。</p>

        <hr>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="p-3 border rounded">
                    <h5>我的物品</h5>
                    <p>查看您已上架的待交換物品。</p>
                    <a href="#" class="btn btn-primary">管理物品</a>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="p-3 border rounded">
                    <h5>瀏覽交換</h5>
                    <p>尋找您感興趣的物品進行交換。</p>
                    <a href="#" class="btn btn-secondary">開始瀏覽</a>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="logout.php" class="btn btn-outline-danger">登出</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
