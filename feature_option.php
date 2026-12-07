<?php
session_start();

// 檢查登入
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php?status=error&message=" . urlencode("請先登入系統"));
    exit;
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>愛分享系統 - 類別選擇</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding-top: 100px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Header */
        .tgo-header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }

        /* Main Card */
        .main-card {
            background: white;
            padding: 50px;
            border-radius: 1rem;
            box-shadow: 0 0 18px rgba(0,0,0,0.08);
            max-width: 900px;
            width: 95%;
            text-align: center;
        }

        h1 {
            margin-bottom: 35px;
            color: #333;
            font-weight: bold;
        }

        /* Button Container */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        /* Square Buttons */
        .option-btn {
            width: 130px;
            height: 130px;
            border: 2px solid #eee;
            border-radius: 25px;
            font-size: 30px;
            font-weight: bold;
            color: #555;
            background: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);

            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .option-btn:hover {
            transform: translateY(-6px);
            border-color: #ee782e;
            color: #ee782e;
            box-shadow: 0 10px 18px rgba(238, 120, 46, 0.2);
        }

        /* Logout Button */
        .logout-btn {
            color: #6c757d;
            border-color: #6c757d;
        }

        .logout-btn:hover {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>

<body>

<header class="fixed-top tgo-header shadow-sm">
    <div class="container py-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-secondary">愛分享系統</h4>

        <a href="logout.php" class="btn btn-outline-secondary btn-sm logout-btn">
            <i class="bi bi-box-arrow-right"></i> 登出
        </a>
    </div>
</header>

<div class="main-card">
    <h1>請選擇服務類別</h1>

    <div class="btn-container">
        <?php
        // 只有檔案存在時才連結，否則顯示「展示版未開放」，避免出現 404
        $services = [
            ['食', 'role_selection.php', '?type=food'],
            ['物', 'item_category.php',  ''],
            ['住', 'index_live.php',     ''],
            ['行', 'role_select.php',    ''],
        ];
        foreach ($services as [$label, $file, $query]):
            if (file_exists(__DIR__ . '/' . $file)): ?>
                <a href="<?= $file . $query ?>" class="option-btn"><?= $label ?></a>
            <?php else: ?>
                <span class="option-btn" style="opacity:.45; cursor:not-allowed;" title="展示版未開放"><?= $label ?><small style="display:block; font-size:12px;">展示版未開放</small></span>
            <?php endif;
        endforeach; ?>
    </div>
</div>

</body>
</html>
