<?php
// 自動建立一個 SQLite 資料庫檔案來儲存題目，這樣就不需要另外設定 MySQL
$db_file = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 如果資料表不存在，就自動建立 questions 資料表
    $pdo->exec("CREATE TABLE IF NOT EXISTS questions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        question_text TEXT NOT NULL,
        question_type TEXT NOT NULL
    )");
} catch (PDOException $e) {
    die("資料庫連線失敗：" . $e->getMessage());
}
?>
