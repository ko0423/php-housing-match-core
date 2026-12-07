<?php
// config.php

// 資料庫設定
define('DB_HOST', 'localhost');
define('DB_NAME', 'member_db'); // 請確認資料庫名稱
define('DB_USER', 'root');
define('DB_PASS', '');

// ================================
// 1️⃣ 建立 PDO 連線
// ================================
function getDbConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("資料庫連線失敗 (PDO): " . $e->getMessage());
    }
}

// ================================
// 2️⃣ 建立 mysqli 連線
// ================================
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("資料庫連線失敗 (mysqli): " . $conn->connect_error);
}
?>
