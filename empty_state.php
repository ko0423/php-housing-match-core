<?php
// empty_state.php — 功能頁「目前沒有資料」時的共用提示畫面（含導覽列）
// 使用前先設定：$empty_title, $empty_msg, $empty_link, $empty_btn
$e = function ($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e($empty_title) ?></title>
<style>
    body { font-family: "Microsoft JhengHei", sans-serif; background: #f4f7f6; margin: 0; }
    .empty { max-width: 460px; margin: 60px auto; background: #fff; padding: 36px 30px; border-radius: 12px;
             box-shadow: 0 4px 12px rgba(0,0,0,.08); text-align: center; color: #555; line-height: 1.7; }
    .empty h2 { color: #333; margin-top: 0; }
    .empty a { display: inline-block; margin-top: 16px; padding: 10px 22px; background: #ff7f50; color: #fff;
               border-radius: 8px; text-decoration: none; }
</style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>
<div class="empty">
    <h2><?= $e($empty_title) ?></h2>
    <p><?= $e($empty_msg) ?></p>
    <?php if (!empty($empty_link)): ?>
        <a href="<?= $e($empty_link) ?>"><?= $e($empty_btn) ?></a>
    <?php endif; ?>
</div>
</body>
</html>
