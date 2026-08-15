<?php
// 1. データベース接続設定
$host = 'localhost';
$dbname = 'casino_db';
$user = 'root'; 
$pass = ''; // 自分の環境に合わせて設定（MAMPなら'root'、XAMPPなら空文字が多いです）

try {
    // データベースに接続
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    // エラーが起きたら例外を投げる設定
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. フォームから届いたデータを受け取る
    $last_name  = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $user_name  = $_POST['user_name'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];

    // 3. パスワードを暗号化（ハッシュ化）
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 4. トランザクション開始（ユーザー登録とポイント付与を「セット」で扱う）
    $pdo->beginTransaction();

    try {
        // ① usersテーブルにデータを挿入
        $sql1 = "INSERT INTO users (last_name, first_name, user_name, email, password_hash) 
                 VALUES (:last_name, :first_name, :user_name, :email, :password_hash)";
        $stmt1 = $pdo->prepare($sql1);
        $stmt1->execute([
            ':last_name' => $last_name,
            ':first_name' => $first_name,
            ':user_name' => $user_name,
            ':email' => $email,
            ':password_hash' => $password_hash
        ]);

        // ② 今作ったユーザーの自動採番IDを取得
        $new_user_id = $pdo->lastInsertId();

        // ③ walletsテーブルに10,000ptを入れて作成
        $sql2 = "INSERT INTO wallets (user_id, current_pt) VALUES (:user_id, 10000)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([':user_id' => $new_user_id]);

        // すべて成功したら確定（コミット）
        $pdo->commit();

        echo "<h2>登録成功！</h2>";
        echo "ようこそ、{$user_name}様。10,000ポイントを付与しました。<br>";
        echo "<a href='index.php'>ログイン画面へ移動</a>";

    } catch (Exception $e) {
        // 途中でエラーが起きたらすべて取り消す（ロールバック）
        $pdo->rollBack();
        throw $e;
    }

} catch (PDOException $e) {
    // メールアドレス重複などのエラー処理
    if ($e->getCode() == 23000) {
        echo "エラー：そのメールアドレスまたはユーザー名は既に使われています。";
    } else {
        echo "データベースエラー：" . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
        <html lang="ja">
        <head>
            <meta charset="UTF-8">
            <title>WELCOME | THE GOLDEN RATIO</title>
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
                    overflow: hidden; 
                }
                .success-container { 
                    text-align: center; 
                    background: rgba(1, 50, 32, 0.95); 
                    padding: 60px 50px; 
                    border-radius: 5px; 
                    border: 1px solid #c5a059; 
                    box-shadow: 0 0 40px rgba(197, 160, 89, 0.3); 
                    animation: fadeIn 1.2s ease-out; 
                }
                
                .logo {
                    font-size: 1.8em;
                    font-weight: bold;
                    color: #c5a059;
                    letter-spacing: 6px;
                    text-transform: uppercase;
                    background: linear-gradient(to right, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    margin-bottom: 30px;
                }

                .welcome-msg {
                    font-size: 1.2em;
                    letter-spacing: 2px;
                    margin-bottom: 10px;
                    color: #fcf6ba;
                }

                h2 { 
                    color: #fff; 
                    font-size: 2.2em; 
                    margin: 10px 0; 
                    font-weight: normal;
                    letter-spacing: 1px;
                }

                .pt-bonus { 
                    font-size: 1.8em; 
                    color: #c5a059; 
                    font-weight: bold; 
                    margin: 30px 0; 
                    padding: 15px;
                    border-top: 1px solid #c5a059;
                    border-bottom: 1px solid #c5a059;
                    display: inline-block;
                }

                .redirect-text { 
                    font-size: 0.8em; 
                    color: #c5a059; 
                    margin-top: 40px; 
                    letter-spacing: 1px;
                }
                
                a { color: #fff; text-decoration: none; border-bottom: 1px solid #fff; }

                @keyframes fadeIn { 
                    from { opacity: 0; transform: scale(0.95); } 
                    to { opacity: 1; transform: scale(1); } 
                }
            </style>
            <meta http-equiv="refresh" content="5;url=index.php">
        </head>
        <body>
            <div class="success-container">
                <div class="logo">The Golden Ratio</div>
                <div class="welcome-msg">WELCOME TO THE ELITE</div>
                <h2>Registration Complete</h2>
                <p>Member: <strong><?php echo htmlspecialchars($user_name); ?></strong></p>
                
                <div class="pt-bonus">
                    CREDIT: 10,000 PT
                </div>
                
                <p class="redirect-text">
                    Redirecting to Login Page in 5 seconds...<br><br>
                    <a href="index.php">Click here to skip</a>
                </p>
            </div>
        </body>
        </html>