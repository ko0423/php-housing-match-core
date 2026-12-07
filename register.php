<?php 
/**
 * register.php - 會員註冊頁面 (最終修正版本)
 * 修正了 Session 衝突和圖片驗證碼調用錯誤，改為純數字顯示。
 */

// 1. 確保 Session 啟動，防止重複啟動的 Notice 錯誤
if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}

// 2. 移除對 'captcha_generator.php' 的依賴，直接生成數字並存入 Session
// 這樣就繞開了 Fatal Error: imagecreatetruecolor() 錯誤。
$code_length = 4;
$captcha_code = str_pad(mt_rand(0, 9999), $code_length, '0', STR_PAD_LEFT);
$_SESSION['captcha_code'] = $captcha_code; 

// 3. 從 Session 中獲取驗證碼 (用於在頁面上直接顯示)
$display_captcha = $_SESSION['captcha_code'] ?? '----';

// 處理 URL 傳遞來的訊息
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>會員註冊</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-container {
            max-width: 480px;
            margin-top: 60px;
            background: white;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .btn-twhsr {
            background-color: #f36c21;
            color: white;
            border: none;
            transition: background-color 0.2s;
        }
        .btn-twhsr:hover {
            background-color: #d85b12;
            color: white;
        }
        /* 樣式：用於凸顯驗證碼數字 */
        .captcha-display {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f36c21;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #fff;
            min-width: 80px;
            text-align: center;
        }
    </style>

    <script>
        function validateForm() {
            const email = document.getElementById('email').value;
            const emailConfirm = document.getElementById('email_confirm').value;
            const pwd = document.getElementById('password').value;
            const pwdConfirm = document.getElementById('password_confirm').value;
            const birth = document.getElementById('birthdate').value;

            if (email !== emailConfirm) {
                alert('兩次輸入的 Email 不相符！');
                return false;
            }
            if (pwd !== pwdConfirm) {
                alert('兩次輸入的密碼不相符！');
                return false;
            }

            // 檢查是否滿18歲
            if (birth) {
                const today = new Date();
                const birthDate = new Date(birth);
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                if (age < 18) {
                    alert('註冊資格需滿18歲！');
                    return false;
                }
            }

            return true;
        }

        function togglePassword(id, iconId) {
            const pwd = document.getElementById(id);
            const icon = document.getElementById(iconId);
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        function refreshCaptcha() {
            // 由於是直接顯示數字，刷新需重新載入整個頁面
            window.location.reload(); 
        }

        // 🚨 修正：確保語音功能能夠正確發出單獨數字的聲音
        function speakCaptcha() {
            // 讀取 HTML 結構中包含驗證碼數字的元素 ID: captcha-value
            const rawCode = document.getElementById("captcha-value").innerText.trim(); 
            
            if (rawCode === '----') {
                 alert("驗證碼尚未生成，請刷新頁面。");
                 return;
            }
            
            // 將數字字符串拆分成單個字符，並用空格連接，實現單獨數字發音
            const textToSpeak = rawCode.split('').join(' '); 
            
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                
                let msg = new SpeechSynthesisUtterance(textToSpeak);
                msg.lang = 'zh-TW';
                msg.rate = 0.8; // 可選：降低語速，讓數字聽起來更清晰
                
                window.speechSynthesis.speak(msg);
            } else {
                alert("您的瀏覽器不支援語音功能。");
            }
        }
    </script>
</head>

<body>
    <div class="container d-flex justify-content-center">
        <div class="register-container">
            <h2>會員註冊</h2>
            
            <?php 
            if (isset($status) && isset($message)):
                $alert_class = ($status === 'success') ? 'alert-success' : 'alert-danger';
            ?>
            <div class="alert <?php echo $alert_class; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <form action="register_save.php" method="post" onsubmit="return validateForm()">
                

                <div class="mb-3">
                    <label class="form-label">姓名</label>
                    <input type="text" name="name" class="form-control" placeholder="請輸入姓名" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="請輸入有效 Email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">確認 Email</label>
                    <input type="email" name="email_confirm" id="email_confirm" class="form-control" placeholder="請再次輸入 Email 以確認" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">密碼</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="4-10位，需含大小寫字母與數字"
                            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{4,10}$"
                            title="密碼需包含大小寫字母、數字，且長度為4到10位" required>
                        
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password','pwd-icon')">
                            <i id="pwd-icon" class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">確認密碼</label>
                    <div class="input-group">
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="請再次輸入密碼" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirm','pwd-confirm-icon')">
                            <i id="pwd-confirm-icon" class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">出生年月日 <small class="text-muted">（註冊資格需滿18歲）</small></label>
                    <input type="text" id="birthdate" name="birthdate" class="form-control"
                    placeholder="YYYY/MM/DD"
                    onfocus="(this.type='date')"
                    onblur="if(!this.value)this.type='text'"
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label">性別</label>
                    <select name="gender" class="form-select" required>
                        <option value="" disabled selected>請選擇</option>
                        <option value="男">男</option>
                        <option value="女">女</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">居住縣市</label>
                    <select name="city" class="form-select" required>
                        <option value="" disabled selected>請選擇</option>
                        <option value="基隆市">基隆市</option>
                        <option value="臺北市">臺北市</option>
                        <option value="新北市">新北市</option>
                        <option value="桃園市">桃園市</option>
                        <option value="新竹縣">新竹縣</option>
                        <option value="新竹市">新竹市</option>
                        <option value="苗栗縣">苗栗縣</option>
                        <option value="臺中市">臺中市</option>
                        <option value="彰化縣">彰化縣</option>
                        <option value="南投縣">南投縣</option>
                        <option value="雲林縣">雲林縣</option>
                        <option value="嘉義市">嘉義市</option>
                        <option value="嘉義縣">嘉義縣</option>
                        <option value="臺南市">臺南市</option>
                        <option value="高雄市">高雄市</option>
                        <option value="屏東縣">屏東縣</option>
                        <option value="宜蘭縣">宜蘭縣</option>
                        <option value="花蓮縣">花蓮縣</option>
                        <option value="臺東縣">臺東縣</option>
                        <option value="澎湖縣">澎湖縣</option>
                        <option value="金門縣">金門縣</option>
                        <option value="連江縣">連江縣</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">驗證碼</label>
                    <div class="d-flex align-items-center">
                        <input type="text" name="captcha" class="form-control me-2" placeholder="請輸入驗證碼" required>
                        
                        <div id="captcha-value" class="captcha-display me-2">
                            <?php echo htmlspecialchars($display_captcha); ?>
                        </div>
                        
                        <button type="button" class="btn btn-outline-secondary btn-sm me-1" onclick="refreshCaptcha()">↻</button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="speakCaptcha()">🔊</button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>請先閱讀</label>
                    <div class="mb-2">
                        <a href="terms.html" target="_blank" class="btn btn-dark btn-sm">會員服務條款</a>
                        <a href="privacy.html" target="_blank" class="btn btn-dark btn-sm">個人資料保護政策</a>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            我已閱讀並同意上述相關規定
                        </label>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-twhsr">註冊</button>
                </div>

                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-link">返回登入</a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
