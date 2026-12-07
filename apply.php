<?php
$house_id = $_GET['id'] ?? 1;
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>租屋申請表 - 專業管理系統</title>
    <style>
        /* 全局樣式對齊 search.php */
        body { 
            font-family: "Microsoft JhengHei", sans-serif; 
            background-color: #f4f7f6; 
            margin: 0; 
            padding: 30px; 
            color: #333; 
        }

        .container { 
            max-width: 900px; 
            margin: 0 auto; 
            background: #fff; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.06); 
        }

        /* 標題樣式對齊 search.php */
        h2 { 
            font-size: 26px;
            font-weight: bold;
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            color: #333;
        }
        h2::before { 
            content: ""; 
            display: inline-block; 
            width: 6px; 
            height: 28px; 
            background: #ff7f50; 
            margin-right: 15px; 
            border-radius: 3px; 
        }

        /* 區塊標題 */
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #ff7f50;
            margin: 35px 0 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* 表單元件設計 */
        label { 
            display: block; 
            font-size: 14px; 
            color: #555; 
            margin-bottom: 8px; 
            font-weight: bold;
        }

        input[type="text"], 
        input[type="email"], 
        input[type="date"], 
        input[type="number"], 
        select, 
        textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-size: 15px; 
            box-sizing: border-box; 
            outline: none; 
            transition: all 0.2s ease;
            background-color: #fafafa;
        }

        /* Focus 狀態效果 */
        input:focus, select:focus, textarea:focus { 
            border-color: #ff7f50; 
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(255, 127, 80, 0.1); 
        }

        /* 檔案上傳特殊樣式 */
        input[type="file"] {
            padding: 8px;
            background: #fdfdfd;
            border: 1px dashed #ccc;
            width: 100%;
            border-radius: 8px;
        }

        /* 佈局控制 */
        .grid-row { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 20px; 
            margin-bottom: 15px; 
        }

        .grid-row-3 { 
            display: grid; 
            grid-template-columns: 1fr 1fr 1fr; 
            gap: 20px; 
            margin-bottom: 15px; 
        }

        /* 送出按鈕對齊 search.php */
        .btn-submit { 
            display: block; 
            width: 100%; 
            padding: 16px; 
            background: #ff7f50; 
            color: #fff; 
            border: none; 
            border-radius: 8px; 
            font-size: 18px; 
            font-weight: bold; 
            cursor: pointer; 
            margin-top: 40px; 
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(255, 127, 80, 0.2);
        }

        .btn-submit:hover { 
            background: #ff6633; 
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 127, 80, 0.3);
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <h2>住宅租賃申請表單</h2>

    <form action="apply_process.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="house_id" value="<?php echo $house_id; ?>">

        <div class="section-title">👤 申請人基本資料</div>
        <div class="grid-row">
            <div>
                <label>姓名</label>
                <input type="text" name="name" required placeholder="請填寫真實姓名">
            </div>
            <div>
                <label>性別</label>
                <select name="gender">
                    <option>男</option>
                    <option>女</option>
                    <option>其他</option>
                </select>
            </div>
        </div>

        <div class="grid-row">
            <div>
                <label>出生日期</label>
                <input type="date" name="birthday">
            </div>
            <div>
                <label>身分證字號</label>
                <input type="text" name="id_number" placeholder="例：A123456789">
            </div>
        </div>

        <div class="grid-row">
            <div>
                <label>聯絡電話</label>
                <input type="text" name="phone" required placeholder="09xx-xxx-xxx">
            </div>
            <div>
                <label>常用 Email</label>
                <input type="email" name="email" placeholder="example@mail.com">
            </div>
        </div>

        <div class="section-title">💼 工作與財務狀況</div>
        <div class="grid-row">
            <div>
                <label>職業</label>
                <input type="text" name="job" placeholder="例： 學生">
            </div>
            <div>
                <label>公司 / 學校名稱</label>
                <input type="text" name="company">
            </div>
        </div>

        <div class="grid-row">
            <div>
                <label>月收入狀況</label>
                <select name="income">
                    <option>2萬以下</option>
                    <option>2-4萬</option>
                    <option>4-6萬</option>
                    <option>6萬以上</option>
                </select>
            </div>
            <div>
                <label>是否需要保證人</label>
                <select name="guarantor">
                    <option value="不需要">不需要</option>
                    <option value="需要">需要</option>
                </select>
            </div>
        </div>

        <div class="section-title">🏠 租屋需求與偏好</div>
        <div class="grid-row">
            <div>
                <label>預計起租日期</label>
                <input type="date" name="start_date">
            </div>
            <div>
                <label>預計租期</label>
                <select name="rent_period">
                    <option>一年 </option>
                    <option>半年</option>
                    <option>兩年以上</option>
                </select>
            </div>
        </div>

        <div class="grid-row-3">
            <div>
                <label>入住人數</label>
                <input type="number" name="people" min="1" value="1">
            </div>
            <div>
                <label>養寵物</label>
                <select name="pet">
                    <option>否</option>
                    <option>是</option>
                </select>
            </div>
            <div>
                <label>室內開伙</label>
                <select name="cook">
                    <option>否</option>
                    <option>是</option>
                </select>
            </div>
        </div>

        <div class="section-title">📁 證明文件上傳 (建議提供以加速審核)</div>
        <div class="grid-row">
            <div>
                <label>身分證正反面影本</label>
                <input type="file" name="id_file">
            </div>
            <div>
                <label>工作證明 / 在學證明</label>
                <input type="file" name="work_file">
            </div>
        </div>

        <div class="section-title">📝 補充說明</div>
        <textarea name="note" rows="4" placeholder="如有其他特殊需求，歡迎在此填寫..."></textarea>

        <button type="submit" class="btn-submit">立即提交租屋申請</button>
    </form>

</div>

</body>
</html>