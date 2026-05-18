<?php
    // タイムゾーンを設定
    date_default_timezone_set('Asia/Tokyo');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP HelloWorld</title>
    <style>
        body { font-family: "Helvetica Neue", Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #333; margin-bottom: 1rem; }
        .msg { color: #666; font-size: 1.2rem; }
        .time { color: #3498db; font-weight: bold; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1><?php print "Hello World!"; ?></h1>
        <p class="msg">ブラウザでPHPを動かしています！</p>
        <p class="time">現在時刻：<?php print date('H:i:s'); ?></p>
    </div>
</body>
</html>