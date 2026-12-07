<?php
/**
 * nav.php — 「住」功能共用導覽列 + 上一個／下一個切換列
 * 用法：在功能頁的 <body> 後面加上 <?php include __DIR__ . '/nav.php'; ?>
 * 想調整功能順序或名稱，只要改下面的 $NAV_FEATURES 即可，所有頁面會同步更新。
 */

$NAV_HUB = 'index_live.php';   // 「住」功能選單（中心頁）

// 依邏輯順序排列：同一角色內依序串連，頭尾連回功能選單
$NAV_FEATURES = [
    'landlord' => [
        'label' => '房東',
        'items' => [
            'upload.php'            => '上傳房源',
            'create_econtract.php'  => '制訂電子契約',
            'landlord_payments.php' => '審核租金繳費',
        ],
    ],
    'tenant' => [
        'label' => '房客',
        'items' => [
            'search.php'      => '房源決策分析',
            'map.php'         => '生活圈與地圖',
            'environment.php' => '環境便利性',
            'apply.php'       => '申請租屋',
            'econtract.php'   => '確認電子簽約',
            'payment.php'     => '租期與繳費',
            'history.php'     => '歷屆租屋資訊',
            'review.php'      => '評價與續租',
        ],
    ],
];

// 不在主清單、但屬於某功能的子頁面 → 對應到所屬功能
$NAV_ALIASES = [
    'search_results.php' => 'search.php',
    'upload_process.php' => 'upload.php',
    'apply_process.php'  => 'apply.php',
];

$nav_current = basename($_SERVER['SCRIPT_NAME']);
$nav_current = $NAV_ALIASES[$nav_current] ?? $nav_current;

// 找出目前頁面所屬角色與前後功能
$nav_role = null; $nav_prev = null; $nav_next = null; $nav_pos = 0; $nav_total = 0;
foreach ($NAV_FEATURES as $role_key => $group) {
    $files = array_keys($group['items']);
    $idx = array_search($nav_current, $files, true);
    if ($idx !== false) {
        $nav_role  = $role_key;
        $nav_pos   = $idx + 1;
        $nav_total = count($files);
        $nav_prev  = $idx > 0 ? $files[$idx - 1] : null;
        $nav_next  = $idx < count($files) - 1 ? $files[$idx + 1] : null;
        break;
    }
}
$nav_is_hub = ($nav_current === $NAV_HUB);
$nav_h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
<style>
    /* 讓原本的頁面內容不被固定的導覽列擋住 */
    html body { padding-top: 64px !important; padding-bottom: 72px !important; box-sizing: border-box; }

    .zn-nav, .zn-pager { font-family: "Microsoft JhengHei", sans-serif; box-sizing: border-box; z-index: 9000; }
    .zn-nav *, .zn-pager * { box-sizing: border-box; }

    .zn-nav { position: fixed; top: 0; left: 0; right: 0; height: 52px; background: #fff;
              border-bottom: 1px solid #e5e7eb; box-shadow: 0 1px 6px rgba(0,0,0,.06);
              display: flex; align-items: center; gap: 10px; padding: 0 12px; }
    .zn-brand { font-weight: 700; color: #ff7f50; text-decoration: none; white-space: nowrap; font-size: 16px;
                padding: 5px 8px; border-radius: 6px; }
    .zn-brand small { font-size: 12.5px; font-weight: 600; color: #888; margin-left: 4px; }
    .zn-brand:hover { background: #fff1eb; }
    .zn-brand.active { background: #ff7f50; color: #fff; }
    .zn-brand.active small { color: #fff; }
    .zn-links { display: flex; align-items: center; gap: 2px; overflow-x: auto; flex: 1; scrollbar-width: none; }
    .zn-links::-webkit-scrollbar { display: none; }
    .zn-group { font-size: 12px; font-weight: 700; padding: 2px 7px; border-radius: 10px; white-space: nowrap; margin: 0 2px 0 6px; }
    .zn-group:first-child { margin-left: 0; }
    .zn-group.landlord { color: #ff7f50; background: #fff1eb; }
    .zn-group.tenant   { color: #007bff; background: #e8f2ff; }
    .zn-link { font-size: 13.5px; color: #444; text-decoration: none; padding: 6px 7px; border-radius: 6px; white-space: nowrap; }
    .zn-link:hover { background: #f1f3f5; }
    .zn-link.active { background: #333; color: #fff; }
    .zn-right { display: flex; gap: 6px; white-space: nowrap; }
    .zn-right a { font-size: 13px; color: #666; text-decoration: none; padding: 6px 8px; border-radius: 6px; }
    .zn-right a:hover { background: #f1f3f5; }

    .zn-pager { position: fixed; bottom: 0; left: 0; right: 0; height: 60px; background: #fff;
                border-top: 1px solid #e5e7eb; box-shadow: 0 -1px 6px rgba(0,0,0,.06);
                display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 0 14px; }
    .zn-pager a, .zn-pager button { font: inherit; font-size: 14px; text-decoration: none; border-radius: 8px;
                padding: 9px 14px; border: 1px solid #ced4da; background: #f8f9fa; color: #333; cursor: pointer;
                white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 38vw;
                width: auto; margin: 0; display: inline-block; line-height: 1.3; }
    .zn-pager a:hover, .zn-pager button:hover { background: #e9ecef; }
    .zn-pager .zn-next { background: #ff7f50; border-color: #ff7f50; color: #fff; }
    .zn-pager .zn-next:hover { background: #f26b38; }
    .zn-mid { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #888; }
    .zn-start { display: flex; gap: 8px; }

    @media (max-width: 640px) {
        .zn-right .zn-hide-sm, .zn-mid .zn-hide-sm { display: none; }
        .zn-pager a, .zn-pager button { padding: 8px 10px; font-size: 13px; }
    }
    @media print { .zn-nav, .zn-pager { display: none; } html body { padding: 0 !important; } }
</style>

<nav class="zn-nav" aria-label="住 功能導覽">
    <a class="zn-brand<?= $nav_is_hub ? ' active' : '' ?>" href="<?= $nav_h($NAV_HUB) ?>"<?= $nav_is_hub ? ' aria-current="page"' : '' ?>>🏠 住<small>功能選單</small></a>
    <div class="zn-links">
        <?php foreach ($NAV_FEATURES as $role_key => $group): ?>
            <span class="zn-group <?= $nav_h($role_key) ?>"><?= $nav_h($group['label']) ?></span>
            <?php foreach ($group['items'] as $file => $label): ?>
                <a class="zn-link<?= $file === $nav_current ? ' active' : '' ?>"
                   href="<?= $nav_h($file) ?>"<?= $file === $nav_current ? ' aria-current="page"' : '' ?>><?= $nav_h($label) ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
    <div class="zn-right">
        <a href="feature_option.php" title="回到 食／物／住／行 選擇">服務類別</a>
    </div>
</nav>

<div class="zn-pager">
    <?php if ($nav_role): ?>
        <?php if ($nav_prev): ?>
            <a href="<?= $nav_h($nav_prev) ?>">‹ 上一個：<?= $nav_h($NAV_FEATURES[$nav_role]['items'][$nav_prev]) ?></a>
        <?php else: ?>
            <a href="<?= $nav_h($NAV_HUB) ?>">‹ 功能選單</a>
        <?php endif; ?>

        <div class="zn-mid">
            <button type="button" onclick="znBack()">↩ 返回上一頁</button>
            <span class="zn-hide-sm"><?= $nav_h($NAV_FEATURES[$nav_role]['label']) ?> <?= $nav_pos ?> / <?= $nav_total ?></span>
        </div>

        <?php if ($nav_next): ?>
            <a class="zn-next" href="<?= $nav_h($nav_next) ?>">下一個：<?= $nav_h($NAV_FEATURES[$nav_role]['items'][$nav_next]) ?> ›</a>
        <?php else: ?>
            <a class="zn-next" href="<?= $nav_h($NAV_HUB) ?>">完成，回功能選單 ›</a>
        <?php endif; ?>
    <?php elseif ($nav_is_hub): ?>
        <?php /* 功能選單頁：底部提供兩條流程的起點 */ ?>
        <button type="button" onclick="znBack()">↩ 返回上一頁</button>
        <div class="zn-start">
            <?php foreach ($NAV_FEATURES as $group): $first = array_key_first($group['items']); ?>
                <a class="zn-next" href="<?= $nav_h($first) ?>">開始<?= $nav_h($group['label']) ?>流程：<?= $nav_h($group['items'][$first]) ?> ›</a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <a href="<?= $nav_h($NAV_HUB) ?>">‹ 功能選單</a>
        <button type="button" onclick="znBack()">↩ 返回上一頁</button>
        <span></span>
    <?php endif; ?>
</div>

<script>
// 畫面較窄、導覽列需要橫向捲動時，自動把目前所在的功能捲到可見位置
(function () {
    var a = document.querySelector('.zn-links .zn-link.active');
    if (!a) return;
    var box = a.parentNode;
    var offset = a.getBoundingClientRect().left - box.getBoundingClientRect().left;
    box.scrollLeft += offset - (box.clientWidth - a.offsetWidth) / 2;
})();
// 返回上一頁：有站內瀏覽紀錄就退回，否則（例如直接開網址）回功能選單
function znBack() {
    var ref = document.referrer;
    if (ref && ref.indexOf(location.host) !== -1 && history.length > 1) { history.back(); }
    else { location.href = <?= json_encode($NAV_HUB) ?>; }
}
</script>
