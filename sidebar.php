<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        nav {
            width: 250px;
            background: #001a11;
            border-right: 1px solid #c5a059;
            padding: 30px;
            display: flex;
            flex-direction: column;
            height: 100vh;
            box-sizing: border-box;
        }

        .nav-logo { font-size: 1.5em; font-weight: bold; color: #c5a059; margin-bottom: 40px; }
        .nav-links a { color: white; text-decoration: none; padding: 15px 0; display: block; border-bottom: 1px solid #003322; }
        .nav-links a.active { color: #c5a059; }
    </style>
    <?php
    // すでに親ページでsession_start()されているはずなので、ここでは不要
    // ポイント取得も親ページで行うのが一般的ですが、安全のために未定義なら取得します
    if (!isset($points)) {
        $host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 
        $pdo_sidebar = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $stmt_sidebar = $pdo_sidebar->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
        $stmt_sidebar->execute([$_SESSION['user_id']]);
        $points = $stmt_sidebar->fetchColumn();
    }
    ?>
    <nav>
        <div class="nav-logo">THE GOLDEN RATIO</div>

        <div class="player-status">
            <div class="status-label">PLAYER</div>
            <div class="status-value"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
            
            <div class="status-label" style="margin-top: 10px;">BALANCE</div>
            <div class="status-value highlight"><?php echo number_format($points); ?> PT</div>
        </div>

        <div class="nav-links">
            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
            <a href="menu.php" class="<?php echo ($current_page == 'menu.php') ? 'active' : ''; ?>">HOME</a>
            <a href="account.php">アカウント</a>
            <a href="ranking.php">ランキング</a>
            <a href="blackjack.php">ブラックジャック</a>
            <a href="roulette.php">ルーレット</a>
            <a href="poker.php">ポーカー</a>
            <a href="settings.php">設定</a>
            <a href="logout.php" style="color: #ff6b6b; margin-top: 10px;">LOGOUT</a>
        </div>
    </nav>
</body>
</html>
