<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_id = $_POST['new_id'];
    $new_pw = $_POST['new_pw'];

    $_SESSION['users'][$new_id] = $new_pw;
    echo "<script>alert('註冊成功！請使用新帳號登入'); location.href='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <title>帳號註冊</title>
    <style>
        body {
            font-family: "Microsoft JhengHei";
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 320px;
        }

        h2 {
            color: #2ecc71;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-reg {
            background: #2ecc71;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>建立帳號</h2>
        <form method="POST">
            <input type="text" name="new_id" placeholder="設定帳號" required>
            <input type="password" name="new_pw" placeholder="設定密碼" required>
            <button type="submit" class="btn-reg">確認註冊</button>
        </form>
        <p style="text-align:center; font-size:13px;"><a href="login.php"
                style="color:#999; text-decoration:none;">返回登入</a></p>
    </div>
</body>

</html>