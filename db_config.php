<?php
header("Content-Type:application/json");

// 資料庫連線設定
$servername = "localhost";
$port = 3307;
$db_username = "root";
$db_password = "";
$dbname = "sqliteopenhelper";

// 设置返回的内容类型为 JSON
header("Content-Type: application/json");

try {
    // 接收并验证 JSON 输入
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null) {
        throw new Exception("无效的 JSON 数据");
    }

    // 检查必要字段
    if (empty($input['username'])) {
        throw new Exception("缺少用户名");
    }

    // 创建数据库连接
    $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
    if ($conn->connect_error) {
        throw new Exception("数据库连接失败: " . $conn->connect_error);
    }

    // 处理数据（示例：插入用户）
    $username = $conn->real_escape_string($input['username']);
    
    // 你可以在这里添加插入数据库的逻辑
    // 例如：$stmt = $conn->prepare("INSERT INTO users (username) VALUES (?)");
    // $stmt->bind_param("s", $username);
    // $stmt->execute();

    // 返回成功的 JSON 响应
    echo json_encode([
        "status" => "success",
        "message" => "接收到账号: " . $username,
        "db_status" => "数据库连接正常"
    ]);

} catch (Exception $e) {
    // 统一错误处理
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
} finally {
    // 关闭数据库连接
    if (isset($conn)) $conn->close();
}
?>
