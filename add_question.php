<?php
// 1. 啟動 Session 並檢查登入狀態
session_start();
if (!isset($_SESSION['login_user'])) {
    // 如果沒登入，強制踢回登入頁
    header("Location: login.php");
    exit;
}

require_once 'db_config.php';
$message = "";

// 2. 處理題目新增邏輯 (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['question_text'])) {
    $q_text = $_POST['question_text'];
    $q_type = $_POST['question_type'];

    if (!empty($q_text)) {
        try {
            $sql = "INSERT INTO questions (question_text, question_type) VALUES (:q_text, :q_type)";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute(['q_text' => $q_text, 'q_type' => $q_type]);

            if ($result) {
                $message = "<div class='alert success'>✅ 題目新增成功！目前題號 ID 為：" . $pdo->lastInsertId() . "</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert error'>❌ 錯誤：" . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <title>新增問卷題目</title>
    <style>
        /* 升級後的 Decoration 樣式 */
        body {
            font-family: "Microsoft JhengHei", sans-serif;
            background-color: #f4f7f6;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .user-bar {
            text-align: right;
            font-size: 0.9em;
            color: #666;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background: #218838;
        }

        .nav {
            margin-top: 20px;
            text-align: center;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- 顯示目前是誰登入 -->
        <div class="user-bar">
            👤 使用者：<strong><?php echo htmlspecialchars($_SESSION['login_user']); ?></strong> |
            <a href="logout.php" style="color:red;">登出</a>
        </div>

        <h2>➕ 新增 AI 問卷題目</h2>

        <?php echo $message; ?>

        <!-- 表單 1：新增題目到資料庫 -->
        <form method="POST">
            <label>題目內容：</label>
            <textarea name="question_text" rows="3" placeholder="例如：你覺得 AI 會取代人類嗎？" required></textarea>

            <label>題目類型：</label>
            <select name="question_type">
                <option value="text">文字簡答</option>
                <option value="choice">單選題</option>
            </select>

            <button type="submit">確認新增題目到系統 🚀</button>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px dashed #ccc;">

        <!-- 表單 2：原本發送給海豚老師的功能 -->
        <h3>📝 快速心得回報</h3>
        <form action="api.php" method="GET">
            <input type="text" name="p_id" placeholder="請輸入學號" required>
            <input type="text" name="nickname" placeholder="你的大名" required>
            <textarea name="ans" rows="3" placeholder="我想對老師說..." required></textarea>
            <input type="hidden" name="q_id" value="1">
            <input type="hidden" name="redirect" value="list_results.php">
            <button type="submit" style="background: #007bff;">送出給海豚老師</button>
        </form>

        <div class="nav">
            <a href="list_results.php">⬅️ 查看目前回答紀錄</a>
        </div>
    </div>

</body>

</html>