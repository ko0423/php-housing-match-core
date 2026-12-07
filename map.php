<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>查看生活圈與地圖 - 苗栗租屋</title>
    <style>
        /* 沿用簡約風格與橘色系設計 */
        body { font-family: "Microsoft JhengHei", sans-serif; background: #f8f9fa; text-align: center; padding: 20px; margin: 0; }
        h1 { font-size: 28px; margin-bottom: 25px; font-weight: bold; color: #333; }
        
        /* 路線顯示框 */
        .route-box { width: 90%; max-width: 520px; padding: 20px; font-size: 18px; border-radius: 15px; border: 2px dashed #ff7f50; background: white; margin: 0 auto 20px auto; color: #666; transition: all 0.3s ease; }
        .route-box.active { border: 2px solid #ff7f50; color: #333; font-weight: bold; background: #fff4f0; }
        
        /* 分析按鈕樣式 */
        .btn-analyze { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #ff7f50; color: white; border-radius: 8px; text-decoration: none; font-size: 16px; transition: 0.3s; font-weight: bold; }
        .btn-analyze:hover { background: #e66a3e; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }

        /* 主要按鈕 */
        .btn-map-open { width: 90%; max-width: 520px; padding: 18px; background: #ff7f50; color: white; border-radius: 20px; font-size: 20px; border: none; margin-bottom: 20px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-map-open:hover { background: #ff6633; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }

        .info-card { width: 90%; max-width: 520px; margin: auto; text-align: left; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .info-card h3 { color: #ff7f50; margin-top: 0; }
        .info-card p { color: #555; line-height: 1.6; font-size: 16px; }


        /* Modal 樣式 */
        .modal-overlay { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); }
        .modal-content { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: white; width: 95%; max-width: 600px; height: 85vh; border-radius: 20px; display: flex; flex-direction: column; overflow: hidden; }
        .modal-map { flex: 1; width: 100%; background-color: #e0e0e0; }
        .modal-map iframe { width: 100%; height: 100%; border: 0; }
        .modal-controls { padding: 20px; background: white; border-top: 1px solid #ddd; }
        .route-select-group { display: flex; align-items: center; margin-bottom: 12px; }
        .route-select-group label { width: 90px; font-weight: bold; font-size: 16px; color: #333; }
        .route-select-group select { flex: 1; padding: 10px; font-size: 16px; border-radius: 8px; border: 1px solid #ccc; outline: none; }
        
        .btn-confirm { width: 100%; padding: 15px; background: #28a745; color: white; border-radius: 12px; font-size: 18px; border: none; margin-top: 10px; cursor: pointer; font-weight: bold; }
        .btn-close-modal { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 40px; height: 40px; font-size: 24px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.3); z-index: 10; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>

    <h1>查看生活圈地圖</h1>
    
    <button class="btn-map-open" onclick="openMapModal()" type="button">🔍 搜尋地標距離</button>
    
    <div class="route-box" id="route-display">點擊上方按鈕查看地標關聯</div>

    <div class="info-card">
        <h3>💡 苗栗學生居住指南</h3>
        <p><b>1. 二坪校區：</b> 周邊多斜坡，建議選擇有停機車位的房源。</p>
        <p><b>2. 八甲校區：</b> 距離市中心較遠，建議確認校車班次或選擇自備交通工具。</p>
        <p><b>3. 南苗商圈：</b> 生活機能最強，美食與採買的首選區域。</p>
    </div>

    <div id="mapModal" class="modal-overlay">
        <div class="modal-content">
            <button class="btn-close-modal" onclick="closeMapModal()">×</button>
            <div class="modal-map">
                <iframe id="map-iframe" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14515.683513251261!2d120.8143118!3d24.5574381!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3469046279f6f6f9%3A0x673400a94e9f5e!2z5ZyL56uL6IGv5ZCI5aSn5a24!5e0!3m2!1szh-TW!2stw!4v1712890000000!5m2!1szh-TW!2stw" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="modal-controls">
                <h3 style="text-align:center; margin-bottom:15px; color:#333;">選擇租屋地標</h3>
                <div class="route-select-group">
                    <label>房源位置：</label>
                    <select id="select-start">
                        <option value="" disabled selected>請選擇地區...</option>
                        <option value="自治路">自治路 (北苗)</option>
                        <option value="中正路">中正路 (南苗)</option>
                        <option value="民族路">民族路 (火車站旁)</option>
                        <option value="府前路">府前路 (縣府旁)</option>
                    </select>
                </div>
                <div class="route-select-group">
                    <label>目標地標：</label>
                    <select id="select-end">
                        <option value="" disabled selected>請選擇地標...</option>
                        <option value="聯合大學(二坪校區)">聯合大學 (二坪校區)</option>
                        <option value="聯合大學(八甲校區)">聯合大學 (八甲校區)</option>
                        <option value="苗栗火車站">苗栗火車站</option>
                        <option value="南苗市場/商圈">南苗市場/商圈</option>
                    </select>
                </div>
                <button type="button" class="btn-confirm" onclick="confirmRoute()">確認地標距離</button>
            </div>
        </div>
    </div>

    <script>
        function openMapModal() { 
            document.getElementById('mapModal').style.display = 'block'; 
        }
        
        function closeMapModal() { 
            document.getElementById('mapModal').style.display = 'none'; 
        }
        
        function confirmRoute() {
            const startLoc = document.getElementById('select-start').value;
            const endLoc = document.getElementById('select-end').value;
            
            if (!startLoc || !endLoc) { 
                alert('請完整選擇「房源位置」與「目標地標」！'); 
                return; 
            }
            
            const displayBox = document.getElementById('route-display');
            const areaKey = encodeURIComponent(startLoc);

            // 更新顯示框內容，並產生進入 SMART 分析的按鈕
            displayBox.innerHTML = `
                🏠 房源：${startLoc} <br> 
                🎓 目標：${endLoc} <br>
                <a href="search_results.php?area=${areaKey}" class="btn-analyze">
                    🎯 查看此區符合需求的房源
                </a>
            `;
            
            displayBox.classList.add('active');
            closeMapModal();
        }

        window.onclick = function(event) { 
            if (event.target == document.getElementById('mapModal')) closeMapModal(); 
        }
    </script>
</body>
</html>