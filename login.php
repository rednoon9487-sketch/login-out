<?php
session_start();
// 如果已經登入，直接跳轉到主畫面
if (isset($_SESSION['login_user'])) {
    header("Location: add_question.php");
    exit;
}

$error_msg = "";

// 確保預設有一組帳密
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = ['admin' => '1234'];
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <title>系統登入</title>
    <style>
        body {
            font-family: "Microsoft JhengHei";
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 320px;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-login {
            background: #667eea;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #5a67d8;
        }

        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .footer-links {
            margin-top: 15px;
            font-size: 13px;
        }

        a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>系統登入</h2>
        <?php if ($error_msg)
            echo "<div class='error'>$error_msg</div>"; ?>
        <form action="receive.php" method="POST">
            <input type="text" name="id" placeholder="請輸入帳號" required>
            <input type="password" name="password" placeholder="請輸入密碼" required>
            <input type="submit" class="btn-login" value="登入">
        </form>
        <div class="footer-links">
            <a href="register.php">建立新帳號</a>
        </div>
    </div>
</body>

</html>