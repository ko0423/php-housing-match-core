<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
if ($conn->connect_error) { die("資料庫連線失敗: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

$contract_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 抓出所有契約供切換（方便 Demo 展示）
$all_contracts = $conn->query("SELECT c.id, c.status, h.title, ra.name AS t_name 
                               FROM e_contracts c 
                               LEFT JOIN houses h ON c.house_id = h.id 
                               LEFT JOIN rental_applications ra ON c.tenant_id = ra.application_id 
                               ORDER BY c.id DESC");

// 若網址沒指定 ?id=，自動抓最新一筆契約
if ($contract_id > 0) {
    $where = "WHERE c.id = $contract_id";
} else {
    $where = "ORDER BY c.id DESC LIMIT 1";
}

$sql = "SELECT c.*, h.address AS house_address, h.title AS house_title,
               ra.name AS t_name, ra.phone AS t_phone, ra.id_number AS t_id_number
        FROM e_contracts c
        LEFT JOIN houses h ON c.house_id = h.id
        LEFT JOIN rental_applications ra ON c.tenant_id = ra.application_id
        $where";

$result = $conn->query($sql);
$data = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;

if (!$data) {
    // 沒有契約時不再跳回選單，改在本頁顯示提示，導覽列仍可使用
    $empty_title = '確認電子簽約';
    $empty_msg   = '目前尚無待確認的電子契約，請先由房東端制訂電子契約。';
    $empty_link  = 'create_econtract.php';
    $empty_btn   = '前往制訂電子契約';
    include __DIR__ . '/empty_state.php';
    exit;
}
$contract_id = $data['id'];
$is_signed = (intval($data['status']) === 1);
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>確認電子簽約 - 住</title>
    <style>
        body { font-family: "Microsoft JhengHei", sans-serif; background-color: #f8f9fa; padding: 20px; color: #333; }
        .container { max-width: 800px; background: #fff; margin: auto; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px; }
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-done { background: #d4edda; color: #155724; }
        .contract-viewer { width: 100%; height: 480px; border: 1px solid #ddd; padding: 25px 30px; overflow-y: scroll; background: #fdfdfd; line-height: 1.8; box-sizing: border-box; border-radius: 8px; }
        .contract-section { font-weight: bold; color: #ff7f50; border-bottom: 2px solid #ff7f50; display: block; margin-top: 18px; margin-bottom: 8px; }
        .data-highlight { color: #007bff; font-weight: bold; text-decoration: underline; }
        .sig-trigger { border: 2px dashed #ff7f50; padding: 20px; text-align: center; cursor: pointer; background: #fff9f6; border-radius: 8px; }
        #sig-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center; }
        .sig-panel { background: white; padding: 20px; border-radius: 10px; text-align: center; }
        canvas { border: 1px solid #ccc; background: #fff; touch-action: none; }
        .btn { width: 100%; padding: 15px; background: #ff7f50; color: white; border: none; border-radius: 6px; font-size: 18px; cursor: pointer; margin-top: 20px; font-weight: bold; }
        .btn:hover { background: #ff6633; }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <div class="top-bar">
        <h1 style="margin:0; font-size:24px;">確認電子租賃契約</h1>
        <div>
            <?php if ($all_contracts && $all_contracts->num_rows > 1): ?>
                <select onchange="location.href='econtract.php?id='+this.value" style="padding:6px; border-radius:6px;">
                    <?php while ($c = $all_contracts->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" <?= ($c['id'] == $contract_id) ? 'selected' : '' ?>>
                            契約 #<?= $c['id'] ?> - <?= htmlspecialchars($c['title']) ?> (<?= htmlspecialchars($c['t_name']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
            <span class="status-badge <?= $is_signed ? 'status-done' : 'status-pending' ?>">
                <?= $is_signed ? '✅ 已正式生效（' . $data['signed_at'] . '）' : '⏳ 待承租人簽署' ?>
            </span>
        </div>
    </div>

    <div class="contract-viewer">
        <h2 style="text-align:center; margin-top:0;">住宅租賃契約書</h2>
        
        <span class="contract-section">立契約書人</span>
        <p>出租人（房東）：<span class="data-highlight"><?= htmlspecialchars($data['landlord_name']) ?></span></p>
        <p>承租人（房客）：<span class="data-highlight"><?= htmlspecialchars($data['t_name']) ?></span>（身分證字號：<?= htmlspecialchars($data['t_id_number']) ?> / 電話：<?= htmlspecialchars($data['t_phone']) ?>）</p>

        <span class="contract-section">第一條：租賃標的</span>
        <p>房源名稱：<span class="data-highlight"><?= htmlspecialchars($data['house_title']) ?></span></p>
        <p>租賃住宅所在地：<span class="data-highlight"><?= htmlspecialchars($data['house_address']) ?></span></p>
        
        <span class="contract-section">第二條：租賃期間</span>
        <p>自 <span class="data-highlight"><?= $data['start_date'] ?></span> 起至 <span class="data-highlight"><?= $data['end_date'] ?></span> 止。</p>
        
        <span class="contract-section">第三條：租金及押金</span>
        <p>每月租金：新臺幣 <span class="data-highlight"><?= number_format($data['rent_amount']) ?></span> 元整。</p>
        <p>擔保金（押金）：新臺幣 <span class="data-highlight"><?= number_format($data['deposit_amount']) ?></span> 元整。</p>
        <p>費用分擔說明：<?= htmlspecialchars($data['fees_detail']) ?></p>

        <span class="contract-section">第四條：特約事項與聯絡資訊</span>
        <p>特約事項：<?= htmlspecialchars($data['special_terms']) ?></p>
        <p>房東通訊地址：<?= htmlspecialchars($data['landlord_address']) ?></p>
        <p>房東聯絡電話：<?= htmlspecialchars($data['landlord_phone']) ?></p>

        <div style="margin-top:30px; border-top: 2px solid #eee; padding-top: 20px; display:flex; gap:40px; flex-wrap:wrap;">
            <div>
                <strong>出租人（房東）簽署：</strong><br>
                <?php if (!empty($data['l_signature'])): ?>
                    <img src="<?= $data['l_signature'] ?>" style="max-height: 90px; margin-top:10px; border: 1px solid #eee; background:#fff;">
                <?php endif; ?>
            </div>
            <?php if ($is_signed && !empty($data['t_signature'])): ?>
            <div>
                <strong>承租人（房客）簽署：</strong><br>
                <img src="<?= $data['t_signature'] ?>" style="max-height: 90px; margin-top:10px; border: 1px solid #eee; background:#fff;">
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$is_signed): ?>
    <form action="complete_sign.php" method="POST" id="finalForm" onsubmit="return validateSign()">
        <input type="hidden" name="contract_id" value="<?= $contract_id ?>">
        <input type="hidden" name="t_sig_data" id="t_sig_data">

        <div style="background:#fff9f6; padding:15px; border-radius:6px; margin: 20px 0;">
            <input type="checkbox" id="confirm" required>
            <label for="confirm"> 我已核對以上資訊，並同意遵守契約之所有條款。</label>
        </div>

        <label style="font-weight:bold;">承租人（您）手寫簽署：</label>
        <div class="sig-trigger" onclick="openSig()">
            <span id="sig-text">✍️ 點擊此處開啟手寫板</span>
            <img id="sig-img" style="max-height: 80px; display: none; margin: 10px auto;">
        </div>

        <button type="submit" class="btn">完成簽署，立即生效</button>
    </form>
    <?php else: ?>
        <div style="text-align:center; margin-top:25px;">
            <a href="payment.php" class="btn" style="display:inline-block; text-decoration:none; width:auto; padding:14px 35px;">前往繳費中心查看租金 →</a>
        </div>
    <?php endif; ?>

</div>

<div id="sig-modal">
    <div class="sig-panel">
        <h3>請在下方空白處簽名</h3>
        <canvas id="canvas" width="450" height="200"></canvas>
        <div style="margin-top:15px;">
            <button type="button" onclick="clearCanvas()" style="padding:10px 20px;">清除</button>
            <button type="button" onclick="saveSig()" style="background:#ff7f50; color:white; border:none; padding:10px 20px; border-radius:5px;">套用簽名</button>
            <button type="button" onclick="closeSig()" style="padding:10px 20px;">取消</button>
        </div>
    </div>
</div>

<script>
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    let drawing = false;
    ctx.lineWidth = 3; ctx.lineJoin = 'round'; ctx.lineCap = 'round'; ctx.strokeStyle = '#000';

    function openSig() { document.getElementById('sig-modal').style.display = 'flex'; }
    function closeSig() { document.getElementById('sig-modal').style.display = 'none'; }
    function clearCanvas() { ctx.clearRect(0, 0, canvas.width, canvas.height); }
    function getPos(e) {
        const r = canvas.getBoundingClientRect();
        const clientX = e.clientX ?? e.touches[0].clientX;
        const clientY = e.clientY ?? e.touches[0].clientY;
        return { x: clientX - r.left, y: clientY - r.top };
    }
    const startDraw = (e) => { drawing = true; ctx.beginPath(); const p = getPos(e); ctx.moveTo(p.x, p.y); };
    const moveDraw = (e) => { if(!drawing) return; e.preventDefault(); const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); };
    const stopDraw = () => drawing = false;

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', moveDraw);
    window.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('touchstart', startDraw);
    canvas.addEventListener('touchmove', moveDraw);
    canvas.addEventListener('touchend', stopDraw);

    function saveSig() {
        const data = canvas.toDataURL();
        document.getElementById('t_sig_data').value = data;
        document.getElementById('sig-img').src = data;
        document.getElementById('sig-img').style.display = 'block';
        document.getElementById('sig-text').style.display = 'none';
        closeSig();
    }

    function validateSign() {
        if (!document.getElementById('t_sig_data').value) {
            alert('請先點擊手寫板完成簽名！');
            return false;
        }
        return true;
    }
</script>
</body>
</html>