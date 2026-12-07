<?php 
session_start(); 

// 處理 URL 傳遞來的訊息
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;

// 在這裡生成並儲存四碼純數字驗證碼到 Session 中
$code_length = 4;
$captcha_code = str_pad(mt_rand(0, 9999), $code_length, '0', STR_PAD_LEFT);
$_SESSION['captcha_code'] = $captcha_code;
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>會員登入</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* ==================== 樣式調整 ==================== */
        body {
            padding-top: 180px !important; 
        }
        .tgo-header {
            background-color: #f8f9fa; 
            border-bottom: 1px solid #dee2e6;
        }
        .tgo-nav .nav-link {
            text-align: center;
            color: #6c757d;  
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid transparent; 
        }
        .tgo-nav .nav-link.active {
            color: #3187c3;  
            font-weight: bold;
            border-bottom: 3px solid #3187c3;  
            background-color: transparent;  
        }
        .tgo-icon {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 0.25rem;
        }
        .form-control::placeholder {
            color: #777; 
            font-size: 0.95rem; 
        }
        /* 訊息置中顯示 */
        .alert-message {
            position: fixed; 
            top: 100px; 
            left: 50%; 
            transform: translateX(-50%); 
            z-index: 1050; 
            width: 100%; 
            max-width: 450px;
        }
        /* 驗證碼顯示區塊樣式 */
        .captcha-display {
            font-size: 1.2rem; 
            font-weight: bold; 
            background-color: #e9ecef;
            min-width: 80px; 
            text-align: center;
        }
    </style>
</head>
<body class="container d-flex flex-column align-items-center" style="min-height:100vh; background-color:#f8f9fa;">
    
    <header class="fixed-top tgo-header shadow-sm">
        <div class="container py-2">
            
            <div class="d-flex justify-content-end align-items-center mb-3">
                <a href="logout.php" class="btn btn-sm btn-outline-secondary">登出/選單</a>
            </div>
            
            <nav class="nav nav-tabs tgo-nav">
                <a class="nav-link active col text-decoration-none" aria-current="page" href="index.php">
                    <i class="bi bi-box-arrow-in-right tgo-icon text-warning"></i>
                    會員登入
                </a>

                <a class="nav-link col text-decoration-none" href="forgot_pw.php">
                    <i class="bi bi-lock tgo-icon"></i>
                    忘記密碼
                </a>

                <a class="nav-link col text-decoration-none" href="register.php">
                    <i class="bi bi-person-plus tgo-icon"></i>
                    註冊帳號
                </a>
            </nav>

        </div>
    </header>

    <?php if (isset($status) && isset($message)): 
        $alert_class = ($status === 'success') ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?php echo $alert_class; ?> alert-dismissible fade show alert-message" role="alert">
        <?php echo htmlspecialchars(urldecode($message)); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 450px; border-radius: 1rem;">
        <h4 class="text-center mb-4 fw-bold">會員登入</h4>

        <form action="login_process.php" method="post" onsubmit="return validateForm()"> 

            <div class="mb-3">
                <input type="text" name="account" id="account" class="form-control" 
                    placeholder="請輸入 Email 帳號" required
                    oninvalid="this.setCustomValidity('請填寫帳號')"
                    oninput="this.setCustomValidity('')">
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="請輸入密碼4-10位，需含大小寫字母與數字" required
                        pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)[A-Za-z\d]{4,10}$"
                        title="請輸入密碼4-10位，需含大小寫字母與數字"
                        oninvalid="this.setCustomValidity('請輸入密碼4-10位，需含大小寫字母與數字')"
                        oninput="this.setCustomValidity('')">
                        
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                        <i id="toggle-icon" class="bi bi-eye" style="color: gray;"></i>
                    </button>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePassword()">
                        <label class="form-check-label" for="showPassword" style="font-size: 0.85rem;">
                            顯示密碼
                        </label>
                    </div>
                    <a href="forget_pw.php" class="btn btn-link p-0 forget_pw">忘記密碼</a>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">驗證碼</label>
                <div class="d-flex align-items-center">
                    <input type="text" name="captcha" id="captcha" class="form-control me-2" placeholder="請輸入驗證碼" required>
                    
                    <span id="captcha-display" class="me-2 border rounded p-2 captcha-display">
                        <?php echo $captcha_code; ?>
                    </span>
                    
                    <button type="button" class="btn btn-outline-secondary btn-sm me-1" onclick="refreshCaptcha()">↻</button>
                    
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="speakCaptcha()">
                        <i class="bi bi-volume-up"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-lg" style="background-color: #ee782e; border-color: #ee782e;">登入</button>
            </div>

        </form>
    </div>

    <script>
        // ==================== JavaScript 函數 ==================== 
        
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('toggle-icon');
            const checkbox = document.getElementById('showPassword');
            
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
                checkbox.checked = true;
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
                checkbox.checked = false;
            }
        }

        // 刷新驗證碼只需要刷新頁面
        function refreshCaptcha() {
            window.location.reload(); 
        }

        // 🚨 關鍵修正：實現單獨數字發音
        function speakCaptcha() {
            const captchaDisplay = document.getElementById('captcha-display');
            const rawCode = captchaDisplay.innerText.trim(); // 獲取原始的四碼數字 (例如 "2584")

            if (rawCode === "") {
                alert("無法取得驗證碼，請刷新頁面。");
                return;
            }
            
            // 將數字字符串拆分成單個字符，並用空格連接
            // 這樣語音合成器會將 "2 5 8 4" 唸成 "二" "五" "八" "四"
            const textToSpeak = rawCode.split('').join(' '); 
            
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                
                const utterance = new SpeechSynthesisUtterance(textToSpeak);

                // 設置語言為中文
                utterance.lang = 'zh-TW'; 
                
                // 可選：降低語速，讓數字聽起來更清晰
                utterance.rate = 0.8; 

                window.speechSynthesis.speak(utterance);
            } else {
                alert("您的瀏覽器不支援語音功能，請更換瀏覽器或更新作業系統。");
            }
        }

        // 表單驗證
        function validateForm() {
            const account = document.getElementById('account').value;
            const password = document.getElementById('password').value;
            const captchaInput = document.getElementById('captcha').value;
            const form = document.querySelector('form'); 

            // 1. 管理者登入判斷
            if (account === 'admin' && password === 'Admin666') {
                form.action = 'admin.php'; 
                return true; 
            }
            
            // 2. 一般會員登入：檢查驗證碼
            if (!captchaInput) {
                alert('請輸入驗證碼！');
                return false; 
            }
            
            // 3. 確保表單提交給 login_process.php
            return true;
        }

    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
