<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
if ($conn->connect_error) { die("資料庫連線失敗: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");

$target_house_id = isset($_GET['house_id']) ? intval($_GET['house_id']) : 0;
$house_info = null;

if ($target_house_id > 0) {
    $stmt = $conn->prepare("SELECT id, title, address, price FROM houses WHERE id = ?");
    $stmt->bind_param("i", $target_house_id);
    $stmt->execute();
    $house_info = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>制訂電子契約 - 出租人</title>
    <style>
        body { font-family: "Microsoft JhengHei", sans-serif; background: #f4f7f6; padding: 20px; color: #333; }
        .container { max-width: 800px; background: #fff; margin: auto; padding: 35px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        h2 { color: #333; border-bottom: 2px solid #ff7f50; padding-bottom: 10px; }
        .section-box { border: 1px solid #eee; padding: 20px; border-radius: 8px; margin-bottom: 20px; background: #fafafa; }
        .section-title { font-weight: bold; color: #ff7f50; border-left: 5px solid #ff7f50; padding-left: 10px; margin-bottom: 15px; font-size: 16px; }
        .highlight-box { background: #fff9f7; border: 1px dashed #ff7f50; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin: 10px 0 5px; font-size: 14px; color: #555; }
        input, select, textarea { width: 100%; padding: 11px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        input[readonly] { background: #e9ecef; color: #555; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .sig-trigger { border: 2px dashed #ff7f50; padding: 20px; text-align: center; cursor: pointer; background: #fff9f6; border-radius: 8px; margin-top: 5px; }
        #sig-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); z-index: 9999; justify-content: center; align-items: center; }
        .sig-panel { background: white; padding: 25px; border-radius: 10px; text-align: center; }
        canvas { border: 1px solid #ccc; background: #fff; touch-action: none; }
        .btn-submit { background: #ff7f50; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 17px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-submit:disabled { background: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>
<div class="container">
    <h2>制訂住宅租賃電子契約</h2>

    <div class="highlight-box">
        <label>步驟 1：請選擇要簽約的房源</label>
        <select onchange="location.href='create_econtract.php?house_id=' + this.value">
            <option value="">-- 請選擇房源 --</option>
            <?php
            $my_houses = $conn->query("SELECT id, title, address FROM houses");
            while ($h = $my_houses->fetch_assoc()): ?>
                <option value="<?= $h['id'] ?>" <?= ($target_house_id == $h['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($h['title']) ?> <?= $h['address'] ? '(' . htmlspecialchars($h['address']) . ')' : '' ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <form action="save_econtract_draft.php" method="POST" onsubmit="return checkForm()">
        <input type="hidden" name="house_id" value="<?= $target_house_id ?>">
        <input type="hidden" name="l_sig_data" id="l_sig_data">

        <div class="section-box">
            <div class="section-title">第一條：租賃標的與承租人</div>
            <label>租賃住宅地址</label>
            <input type="text" name="house_address" value="<?= htmlspecialchars($house_info['address'] ?? '') ?>" placeholder="請輸入完整租屋地址" required <?= ($target_house_id == 0) ? 'disabled' : '' ?>>

            <label>指定承租人</label>
            <select name="application_id" id="app_select" required <?= ($target_house_id == 0) ? 'disabled' : '' ?> onchange="fillStartDate(this)">
                <?php if ($target_house_id == 0): ?>
                    <option value="">請先在上方選擇房源...</option>
                <?php else:
                    // 過濾重複申請人，只抓取每位申請人（依姓名與電話區分）最新的一筆申請紀錄
                    $t_sql = "SELECT application_id, name, phone, start_date, rent_period 
                              FROM rental_applications 
                              WHERE application_id IN (
                                  SELECT MAX(application_id) 
                                  FROM rental_applications 
                                  WHERE house_id = $target_house_id 
                                  GROUP BY name, phone
                              ) 
                              ORDER BY application_id DESC";
                    $t_res = $conn->query($t_sql);
                    if ($t_res && $t_res->num_rows > 0): ?>
                        <option value="">-- 請選擇申請租客 --</option>
                        <?php while ($t = $t_res->fetch_assoc()): ?>
                            <option value="<?= $t['application_id'] ?>" data-start="<?= $t['start_date'] ?>">
                                <?= htmlspecialchars($t['name']) ?>（電話：<?= htmlspecialchars($t['phone']) ?> / 預計起租：<?= $t['start_date'] ?>）
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option value="">此房源目前尚無租客申請紀錄</option>
                    <?php endif;
                endif; ?>
            </select>
        </div>

        <div class="section-box">
            <div class="section-title">第二條：租賃期間、租金與押金</div>
            <div class="grid-2">
                <div>
                    <label>租期開始日</label>
                    <input type="date" name="start_date" id="start_date" required>
                </div>
                <div>
                    <label>租期結束日</label>
                    <input type="date" name="end_date" id="end_date" required>
                </div>
            </div>
            <div class="grid-2">
                <div>
                    <label>每月租金（新臺幣 / 元）</label>
                    <input type="number" name="rent_amount" value="<?= ($house_info['price'] ?? 0) > 0 ? $house_info['price'] : '6500' ?>" placeholder="例如：6500" required>
                </div>
                <div>
                    <label>押金金額（新臺幣 / 元）</label>
                    <input type="number" name="deposit_amount" value="13000" placeholder="例如：13000" required>
                </div>
            </div>
            <label>額外費用分擔（如水電、網路、管理費）</label>
            <input type="text" name="fees_detail" value="電費一度5元，含水費、網路及第四台">
            <label>特約事項</label>
            <textarea name="special_terms" rows="2">室內全面禁菸、禁止飼養寵物，退租時需恢復原狀。</textarea>
        </div>

        <div class="section-box">
            <div class="section-title">第三條：出租人（房東）資訊與簽署</div>
            <div class="grid-2">
                <div>
                    <label>房東姓名</label>
                    <input type="text" name="landlord_name" value="王大明" placeholder="請輸入房東姓名" required>
                </div>
                <div>
                    <label>房東聯絡電話</label>
                    <input type="text" name="landlord_phone" value="0912-345-678" placeholder="09xx-xxx-xxx" required>
                </div>
            </div>
            <label>房東通訊地址</label>
            <input type="text" name="landlord_address" value="苗栗縣苗栗市恭敬里聯大1號" placeholder="請輸入房東通訊地址" required>

            <label>出租人（房東）手寫簽署</label>
            <div class="sig-trigger" onclick="openSig()">
                <span id="sig-text">✍️ 點擊此處開啟房東手寫簽名板</span>
                <img id="sig-img" style="max-height: 80px; display: none; margin: 10px auto;">
            </div>
        </div>

        <button type="submit" class="btn-submit" <?= ($target_house_id == 0) ? 'disabled' : '' ?>>制訂完畢並傳送給租客確認</button>
    </form>
</div>

<div id="sig-modal">
    <div class="sig-panel">
        <h3>房東請在下方空白處簽名</h3>
        <canvas id="canvas" width="450" height="200"></canvas>
        <div style="margin-top:15px;">
            <button type="button" onclick="clearCanvas()" style="padding:8px 18px;">清除</button>
            <button type="button" onclick="saveSig()" style="background:#ff7f50; color:white; border:none; padding:8px 18px; border-radius:5px;">套用簽名</button>
            <button type="button" onclick="closeSig()" style="padding:8px 18px;">取消</button>
        </div>
    </div>
</div>

<script>
function fillStartDate(sel) {
    const opt = sel.options[sel.selectedIndex];
    const start = opt.getAttribute('data-start');
    if (start) {
        document.getElementById('start_date').value = start;
        const d = new Date(start);
        d.setFullYear(d.getFullYear() + 1);
        document.getElementById('end_date').value = d.toISOString().split('T')[0];
    }
}

function checkForm() {
    if (!document.getElementById('l_sig_data').value) {
        alert('請先點擊簽名板完成房東手寫簽署！');
        return false;
    }
    return true;
}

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
const moveDraw = (e) => { if (!drawing) return; e.preventDefault(); const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); };
const stopDraw = () => drawing = false;

canvas.addEventListener('mousedown', startDraw);
canvas.addEventListener('mousemove', moveDraw);
window.addEventListener('mouseup', stopDraw);
canvas.addEventListener('touchstart', startDraw);
canvas.addEventListener('touchmove', moveDraw);
canvas.addEventListener('touchend', stopDraw);

function saveSig() {
    const data = canvas.toDataURL();
    document.getElementById('l_sig_data').value = data;
    document.getElementById('sig-img').src = data;
    document.getElementById('sig-img').style.display = 'block';
    document.getElementById('sig-text').style.display = 'none';
    closeSig();
}
</script>
</body>
</html>