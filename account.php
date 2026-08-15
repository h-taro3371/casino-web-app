<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // 1. ユーザーの詳細情報を取得
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_data = $stmt->fetch();

    // 2. 所持ポイントを取得（サイドバーと表示用）
    $stmt_pt = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt_pt->execute([$_SESSION['user_id']]);
    $points = $stmt_pt->fetchColumn();

    // 3. 現在のランキング順位を計算
    // 自分よりポイントが多い人数を数えて +1 する
    $stmt_rank = $pdo->prepare("SELECT COUNT(*) + 1 FROM wallets WHERE current_pt > ?");
    $stmt_rank->execute([$points]);
    $my_rank = $stmt_rank->fetchColumn();

} catch (PDOException $e) {
    die("エラーが発生しました。");
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ACCOUNT | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .account-container {
            width: 100%;
            max-width: 600px;
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid #c5a059;
            padding: 40px;
            text-align: center;
            box-shadow: 0 0 30px rgba(197, 160, 89, 0.1);
        }

        /* プロフィール写真（アバター）エリア */
        .profile-pic {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 4px solid #c5a059; /* 枠線を少し太くし、存在感をアップ */
            margin: 0 auto 20px;
            background: radial-gradient(circle, #004d40 0%, #001a11 100%); /* 深みのあるグラデーション */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 3.5em;
            color: #c5a059;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(197, 160, 89, 0.4); /* ふんわり光るような影を追加 */
            transition: transform 0.3s ease;
        }

        /* ホバー時に少し大きくする演出 */
        .profile-pic:hover {
            transform: scale(1.05);
        }

        .profile-pic img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* 画像を中央でトリミング */
            display: block;
        }

        h2 {
            color: #c5a059;
            letter-spacing: 3px;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .info-grid {
            text-align: left;
            margin-top: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
        }

        .info-label {
            color: #c5a059;
            font-size: 0.8em;
            letter-spacing: 1px;
        }

        .info-value {
            color: #fff;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .highlight-value {
            color: #fcf6ba;
            font-size: 1.2em;
            text-shadow: 0 0 10px rgba(197, 160, 89, 0.3);
        }

        .edit-btn {
            display: inline-block;
            margin-top: 30px;
            color: #c5a059;
            text-decoration: none;
            border: 1px solid #c5a059;
            padding: 10px 25px;
            font-size: 0.8em;
            transition: 0.3s;
        }
        .edit-btn:hover {
            background: #c5a059;
            color: #000;
        }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<main>
    <div class="account-container">
        <div class="profile-pic">
            <?php if (!empty($user_data['profile_image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($user_data['profile_image']); ?>" alt="Profile Picture">
            <?php else: ?>
                <span><?php echo mb_substr(htmlspecialchars($user_data['user_name']), 0, 1); ?></span>
            <?php endif; ?>
        </div>
        
        <h2>Member Profile</h2>

        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">USER NAME</span>
                <span class="info-value"><?php echo htmlspecialchars($user_data['user_name']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">REAL NAME</span>
                <span class="info-value"><?php echo htmlspecialchars($user_data['last_name'] . " " . $user_data['first_name']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">E-MAIL</span>
                <span class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">CURRENT BALANCE</span>
                <span class="info-value highlight-value"><?php echo number_format($points); ?> PT</span>
            </div>
            <div class="info-item">
                <span class="info-label">WORLD RANKING</span>
                <span class="info-value highlight-value">No. <?php echo $my_rank; ?></span>
            </div>
        </div>

        <a href="settings.php" class="edit-btn">EDIT PROFILE</a>
    </div>
</main>

</body>
</html>