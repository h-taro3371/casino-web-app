<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $stmt = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $points = $stmt->fetchColumn(); 
} catch (Exception $e) { $points = 0; }
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>LOBBY | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-section { margin-bottom: 30px; text-align: center; }
        .welcome-section h1 {
            font-size: 2.2em;
            color: #c5a059;
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 5px;
            margin: 0;
        }
        .game-grid { display: flex; gap: 20px; justify-content: center; }
        .game-card {
            background: rgba(1, 50, 32, 0.8);
            width: 220px; /* 横幅を縮小 */
            padding: 30px 15px;
            border: 1px solid #c5a059;
            text-decoration: none;
            color: white;
            text-align: center;
            transition: 0.3s;
        }
        .game-card:hover { transform: translateY(-5px); background: rgba(1, 70, 45, 0.9); }
        .game-card h3 { color: #c5a059; margin-bottom: 10px; font-size: 1.2em; }
        .game-card p { font-size: 0.75em; color: #b2dfdb; margin: 0; }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<main>
    <div class="welcome-section">
        <p style="letter-spacing: 3px; color: #fcf6ba; font-size: 0.7em;">THE EXCLUSIVE CLUB</p>
        <h1>Select Your Game</h1>
    </div>

    <div class="game-grid">
        <a href="blackjack.php" class="game-card">
            <h3>Blackjack</h3>
            <p>21を狙う、カジノの王道。</p>
        </a>
        <a href="roulette.php" class="game-card">
            <h3>Roulette</h3>
            <p>運命を回転盤に託せ。</p>
        </a>
        <a href="poker.php" class="game-card">
            <h3>Poker</h3>
            <p>最強の役で勝利を掴め。</p>
        </a>
    </div>
</main>

</body>
</html>