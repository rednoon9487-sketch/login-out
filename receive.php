<?php
session_start();
$user_id = $_POST['id'] ?? '';
$user_pw = $_POST['password'] ?? '';

// 確保預設有一組帳密
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = ['admin' => '1234'];
}

echo '<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Microsoft JhengHei"; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .message-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .success { color: #2ecc71; }
        .error { color: #e74c3c; }
        a { display: inline-block; margin-top: 20px; color: white; background: #3498db; padding: 10px 20px; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        a:hover { background: #2980b9; }
        .link-back { background: transparent; color: #3498db; border: 1px solid #3498db; }
        .link-back:hover { background: #3498db; color: white; }
    </style>
</head>
<body>
    <div class="message-box">';

if (isset($_SESSION['users'][$user_id]) && $_SESSION['users'][$user_id] === $user_pw) {
    $_SESSION['login_user'] = $user_id; // 記錄登入狀態
    echo '<h1 class="success">✅ 登入成功！</h1>';
    echo '<p>歡迎回來，' . htmlspecialchars($user_id) . '</p>';
    echo '<a href="add_question.php">進入系統</a>';
} else {
    echo '<h1 class="error">❌ 登入失敗</h1>';
    echo '<p>帳號或密碼不正確。</p>';
    echo '<a href="login.php" class="link-back">← 返回重新嘗試</a>';
}

echo '    </div>
</body>
</html>';
?>
