<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="UTF-8">
<title>環境評估報告 - 專業版</title>
<style>
    body { font-family: "Microsoft JhengHei", sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
    .container { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
    
    .card { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    
    .report-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
    .score-circle { width: 100px; height: 100px; border: 5px solid #ff7f50; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold; color: #ff7f50; }
    
    .item-label { display: flex; justify-content: space-between; font-size: 15px; font-weight: bold; margin-bottom: 8px; }
    .bar-bg { height: 10px; background: #eee; border-radius: 5px; margin-bottom: 20px; overflow: hidden; }
    .bar-fill { height: 100%; background: linear-gradient(90deg, #ff7f50, #ffb38a); border-radius: 5px; }
    
    .tag { display: inline-block; background: #fff4f0; color: #ff7f50; padding: 8px 15px; border-radius: 20px; margin: 5px; font-size: 14px; font-weight: 500; border: 1px solid rgba(255,127,80,0.2); }
    
    .btn-apply { display: block; text-align: center; background: #ff7f50; color: white; padding: 15px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 30px; transition: 0.3s; }
    .btn-apply:hover { background: #ff6633; transform: scale(1.02); }
</style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

<div class="container">
    <div class="card">
        <div class="report-header">
            <div>
                <h2 style="margin:0;">房源環境便利性報告</h2>
                <p style="color: #777;">基於大數據分析之周邊生活機能評分</p>
            </div>
            <div class="score-circle">87</div>
        </div>

        <div class="analysis-box">
            <div class="item-label"><span>🚇 交通便利性</span><span>90%</span></div>
            <div class="bar-bg"><div class="bar-fill" style="width: 90%;"></div></div>

            <div class="item-label"><span>🏪 生活機能</span><span>88%</span></div>
            <div class="bar-bg"><div class="bar-fill" style="width: 88%;"></div></div>

            <div class="item-label"><span>🏫 教育資源</span><span>82%</span></div>
            <div class="bar-bg"><div class="bar-fill" style="width: 82%;"></div></div>

            <div class="item-label"><span>🏥 醫療資源</span><span>85%</span></div>
            <div class="bar-bg"><div class="bar-fill" style="width: 85%;"></div></div>
        </div>

        <a href="apply.php?id=1" class="btn-apply">符合需求，立即申請租屋</a>
    </div>

    <div class="card">
        <h3 style="border-left: 5px solid #ff7f50; padding-left: 10px;">周邊特色標籤</h3>
        <div style="margin-top: 20px;">
            <span class="tag"># 捷運5分鐘</span>
            <span class="tag"># 超商密集</span>
            <span class="tag"># 優質學區</span>
            <span class="tag"># 步行生活圈</span>
            <span class="tag"># 寧靜巷弄</span>
            <span class="tag"># 友善寵物</span>
        </div>
    </div>
</div>

</body>
</html>