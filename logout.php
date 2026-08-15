<?php
// 1. ログアウト処理：確認ボタン(YES)が押された場合
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_start();
    $_SESSION = array();
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>LOGOUT | THE GOLDEN RATIO</title>
</head>
<body style="margin: 0; background: #001a11; font-family: 'Georgia', serif; display: flex; justify-content: center; align-items: center; height: 100vh;">

    <div style="background:#001a11; border:1px solid #c5a059; padding:50px; text-align:center; width:350px; box-shadow: 0 0 30px rgba(197, 160, 89, 0.4);">
        <h2 style="color:#c5a059; margin-top:0; letter-spacing: 3px; font-size: 1.5em;">CONFIRM LOGOUT</h2>
        <p style="color:white; margin-bottom:40px; font-size: 1.1em;">ログアウトしてもよろしいですか？</p>
        
        <div style="display:flex; justify-content:center; gap:30px;">
            <button onclick="location.href='logout.php?confirm=yes'" style="background:transparent; border:1px solid #c5a059; color:#c5a059; padding:10px 30px; cursor:pointer; font-family: 'Georgia', serif; font-size: 1em; transition: 0.3s;">YES</button>
            
            <button onclick="location.href='menu.php'" style="background:#c5a059; border:none; color:#001a11; padding:10px 30px; cursor:pointer; font-family: 'Georgia', serif; font-size: 1em; font-weight:bold; transition: 0.3s;">CANCEL</button>
        </div>
    </div>

</body>
</html>