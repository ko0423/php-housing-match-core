<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'rental_system');
$conn->set_charset("utf8mb4");

$sql = "SELECT p.*, t.name as t_name, h.title as h_title 
        FROM rent_payments p
        LEFT JOIN rental_applications t ON p.tenant_id = t.application_id
        LEFT JOIN houses h ON p.house_id = h.id
        WHERE p.status = 'pending'
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>房東管理 ─ 收款審核中心</title>
    <style>
        :root {
            --primary: #2d3436;
            --accent: #0984e3;
            --success: #00b894;
            --bg: #f5f6fa;
            --text: #2d3436;
            --text-light: #636e72;
        }

        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; 
            background: var(--bg); 
            color: var(--text);
            margin: 0;
            padding: 40px 20px;
            line-height: 1.6;
        }

        .container { 
            max-width: 1000px; 
            margin: auto; 
        }

        .header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .card { 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.02), 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
        }

        th { 
            background: #fafafa;
            padding: 16px; 
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
            text-align: left;
            border-bottom: 2px solid var(--bg);
        }

        td { 
            padding: 20px 16px; 
            border-bottom: 1px solid #f1f2f6; 
            font-size: 15px;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #fdfdfd; }

        /* 標籤樣式 */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-transfer { background: #e1f5fe; color: #0288d1; }
        .badge-cash { background: #fff3e0; color: #ef6c00; }

        /* 金額強調 */
        .amount {
            font-family: 'Monaco', 'Consolas', monospace;
            font-weight: 700;
            color: var(--primary);
        }

        /* 證明按鈕 */
        .btn-view {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-view:hover { text-decoration: underline; }

        /* 確認按鈕 */
        .btn-ok { 
            background: var(--primary); 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-size: 14px; 
            font-weight: 600;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-ok:hover { 
            background: #000;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }


        .empty-state {
            padding: 60px;
            text-align: center;
            color: var(--text-light);
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <div class="header">
        <h2>租金審核中心</h2>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>租客姓名</th>
                    <th>租金金額</th>
                    <th>支付方式</th>
                    <th>匯款證明</th>
                    <th style="text-align: right;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($row['t_name']); ?></td>
                        <td class="amount">$<?php echo number_format($row['amount']); ?></td>
                        <td>
                            <span class="badge <?php echo $row['pay_method'] == 'transfer' ? 'badge-transfer' : 'badge-cash'; ?>">
                                <?php echo $row['pay_method'] == 'transfer' ? '銀行轉帳' : '現金面交'; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['proof_img']): ?>
                                <a href="<?php echo $row['proof_img']; ?>" class="btn-view" target="_blank">查看附件檔案</a>
                            <?php else: ?>
                                <span style="color: #ccc;">未提供證明</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <a href="confirm_payment.php?id=<?php echo $row['id']; ?>" class="btn-ok" onclick="return confirm('確認此筆款項已入帳？')">核對入帳</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">目前無待處理的繳費通知</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
