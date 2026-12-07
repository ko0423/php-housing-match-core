<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<title>上傳房源</title>
<style>
body {
    font-family: "Microsoft JhengHei", sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh; /* 原本是 height:100vh，表單比畫面高時上半部會被切掉 */
    box-sizing: border-box;
}

.container {
    width: 100%;
    max-width: 600px;
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    font-size: 22px;
    color: #333;
    margin-bottom: 25px;
}

/* 表單 */
.form-group {
    margin-bottom: 18px;
}
label {
    font-size: 15px;
    font-weight: 600;
    color: #333;
}
input[type="text"],
input[type="number"],
input[type="file"],
input[type="date"],
textarea,
select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

/* 日期區塊並排 */
.date-range {
    display: flex;
    gap: 10px;
}
.date-range input[type="date"] {
    flex: 1;
}

/* 按鈕 */
.btn {
    width: 100%;
    padding: 14px;
    margin-top: 15px;
    font-size: 16px;
    color: #fff;
    background-color: #ff7f50; /* 橘色 */
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s;
}
.btn:hover {
    background-color: #ff6633; /* 深橘色 hover */
}

</style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <h1>上傳房源資訊</h1>

    <form action="upload_process.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>房源名稱</label>
            <input type="text" name="title" placeholder="例如：學生套房 5 坪" required>
        </div>

        <div class="form-group">
            <label>地址</label>
            <input type="text" name="address" placeholder="例如：苗栗市苗栗區..." required>
        </div>

        <div class="form-group">
    <label>租金（每月）</label>
    <input type="number" name="price" placeholder="例如：7500" step="500" required>
</div>


        <div class="form-group">
            <label>房型</label>
            <select name="type" required>
                <option value="">請選擇</option>
                <option value="雅房">雅房</option>
                <option value="套房">套房</option>
                <option value="整層住家">整層住家</option>
                <option value="分租套房">分租套房</option>
            </select>
        </div>

        <div class="form-group">
            <label>可出租時段</label>
            <div class="date-range">
                <input type="date" name="start_date" required>
                <input type="date" name="end_date" required>
            </div>
        </div>

        <div class="form-group">
            <label>設備（可複選）</label><br>
            <input type="checkbox" name="equip[]" value="車位"> 車位　
            <input type="checkbox" name="equip[]" value="電梯"> 電梯　
            <input type="checkbox" name="equip[]" value="冷氣"> 冷氣　
            <input type="checkbox" name="equip[]" value="熱水器"> 熱水器　
            <input type="checkbox" name="equip[]" value="陽台"> 陽台　
            <input type="checkbox" name="equip[]" value="沙發"> 沙發　
            <input type="checkbox" name="equip[]" value="衣櫃"> 衣櫃　
            <input type="checkbox" name="equip[]" value="乾濕分離"> 乾濕分離　
            <input type="checkbox" name="equip[]" value="冰箱"> 冰箱　
            <input type="checkbox" name="equip[]" value="洗衣機"> 洗衣機　
            <input type="checkbox" name="equip[]" value="電視"> 電視　
        
        </div>

        <div class="form-group">
            <label>房源照片（最多 5 張）</label>
            <input type="file" name="photos[]" accept="image/*" multiple>
        </div>

        <div class="form-group">
            <label>詳細描述</label>
            <textarea name="description" rows="4" placeholder="補充交通、環境、限制事項等"></textarea>
        </div>

        <button type="submit" class="btn">送出上傳</button>
    </form>

</div>

</body>
</html>
