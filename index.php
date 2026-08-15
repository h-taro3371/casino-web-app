<?php
session_start();

// すでにログインしている場合はゲーム選択画面へ飛ばす
if (isset($_SESSION['user_id'])) {
    header('Location: menu.php');
    exit;
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- 前回と同じDB接続と照合処理 ---
    $host = 'localhost';
    $dbname = 'casino_db';
    $user = 'root'; 
    $pass = ''; 

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user_data = $stmt->fetch();

        if ($user_data && password_verify($password, $user_data['password_hash'])) {
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['user_name'] = $user_data['user_name'];
            header('Location: menu.php');
            exit;
        } else {
            $error_message = "メールアドレスまたはパスワードが正しくありません。";
        }
    } catch (PDOException $e) {
        $error_message = "エラーが発生しました。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>THE GOLDEN RATIO | LOGIN</title>
    <style>
        body { 
            background-color: #002d20; 
            background-image: radial-gradient(circle, #004d40 0%, #002d20 100%);
            color: white; 
            font-family: 'Times New Roman', serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background: rgba(1, 50, 32, 0.95); 
            width: 380px; 
            padding: 50px 40px; 
            border-radius: 5px; 
            border: 1px solid #c5a059; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.7); 
            text-align: center;
        }
        /* ロゴ：THE GOLDEN RATIO */
        .logo {
            font-size: 2.2em;
            font-weight: bold;
            color: #c5a059;
            letter-spacing: 4px;
            margin-bottom: 5px;
            text-transform: uppercase;
            background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0px 2px 2px rgba(0,0,0,0.5));
        }
        .sub-logo {
            font-size: 0.7em;
            color: #c5a059;
            letter-spacing: 8px;
            margin-bottom: 40px;
            text-transform: uppercase;
            border-top: 1px solid #c5a059;
            padding-top: 5px;
            display: inline-block;
        }
        input { 
            width: 100%; 
            padding: 15px; 
            margin: 12px 0; 
            border-radius: 0px; 
            border: 1px solid #333; 
            background: #f4f4f4;
            box-sizing: border-box; 
            font-size: 14px;
        }
        button { 
            width: 100%; 
            background: #c5a059; 
            color: white; 
            padding: 15px; 
            border: none; 
            cursor: pointer; 
            font-weight: bold; 
            margin-top: 25px;
            letter-spacing: 2px;
            transition: 0.4s;
        }
        button:hover { 
            background: #a68443;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.5);
        }
        .error { color: #ff6b6b; font-size: 0.85em; margin-bottom: 15px; }
        .footer-links { margin-top: 30px; font-size: 0.8em; }
        .footer-links a { color: #c5a059; text-decoration: none; border-bottom: 1px solid transparent; transition: 0.3s; }
        .footer-links a:hover { border-bottom: 1px solid #c5a059; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">The Golden Ratio</div>
        <div class="sub-logo">Premium Casino</div>
        
        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="E-MAIL ADDRESS" required>
            <input type="password" name="password" placeholder="PASSWORD" required>
            <button type="submit">LOGIN</button>
        </form>

        <div class="footer-links">
            <a href="signup.php">CREATE NEW ACCOUNT</a>
        </div>
    </div>
</body>
</html>