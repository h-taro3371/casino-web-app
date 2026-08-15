<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 
$message = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_data = $stmt->fetch();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_user_name = $_POST['user_name'];
        $new_email = $_POST['email'];
        $image_name = $user_data['profile_image'];

        if (!empty($_FILES['profile_pic']['name'])) {
            $extension = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $image_name = "user_" . $_SESSION['user_id'] . "_" . time() . "." . $extension;
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/" . $image_name);
        }

        $update = $pdo->prepare("UPDATE users SET user_name = ?, email = ?, profile_image = ? WHERE id = ?");
        if ($update->execute([$new_user_name, $new_email, $image_name, $_SESSION['user_id']])) {
            $_SESSION['user_name'] = $new_user_name;
            $message = "SUCCESSFULLY UPDATED";
            $stmt->execute([$_SESSION['user_id']]);
            $user_data = $stmt->fetch();
        }
    }

    $stmt_pt = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt_pt->execute([$_SESSION['user_id']]);
    $points = $stmt_pt->fetchColumn();

} catch (PDOException $e) {
    $message = "ERROR: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>SETTINGS | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* メインエリアを1画面に固定 */
        main {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            padding: 20px;
        }

        h1 { 
            color: #c5a059; 
            margin: 0 0 15px 0; 
            letter-spacing: 5px; 
            font-size: 1.8em;
        }

        .settings-container {
            width: 100%;
            max-width: 450px; /* 少し横幅をスリムに */
            background: rgba(0, 0, 0, 0.7);
            border: 1px solid #c5a059;
            padding: 25px;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
        }

        .msg { 
            text-align: center; 
            color: #fcf6ba; 
            font-size: 0.8em; 
            margin-bottom: 10px; 
            font-weight: bold;
        }

        /* プロフィール写真エリアのコンパクト化 */
        .current-profile { text-align: center; margin-bottom: 10px; }
        .profile-preview {
            width: 90px; height: 90px; /* サイズダウン */
            border-radius: 50%;
            border: 2px solid #c5a059; margin: 0 auto 10px;
            overflow: hidden; background: #002d20;
            display: flex; justify-content: center; align-items: center;
        }
        .profile-preview img { width: 100%; height: 100%; object-fit: cover; }
        .profile-preview span { font-size: 2.5em; color: #c5a059; }

        label { 
            display: block; 
            color: #c5a059; 
            font-size: 0.7em; 
            margin-top: 12px; 
            letter-spacing: 1px; 
            text-align: left;
        }

        input[type="text"], input[type="email"] {
            width: 100%; padding: 10px; margin-top: 4px; 
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(197, 160, 89, 0.3); 
            color: white; box-sizing: border-box;
            outline: none;
        }

        input[type="file"] {
            font-size: 0.7em;
            color: #b2dfdb;
            margin-top: 5px;
        }

        .save-btn {
            width: 100%; background: #c5a059; color: black; border: none;
            padding: 12px; margin-top: 25px; cursor: pointer; 
            font-weight: bold; letter-spacing: 2px; transition: 0.3s;
        }
        .save-btn:hover { background: #fcf6ba; transform: scale(1.02); }

    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<main>
    <h1>ACCOUNT SETTINGS</h1>
    
    <div class="settings-container">
        <?php if ($message): ?>
            <div class="msg">◆ <?php echo $message; ?> ◆</div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="current-profile">
                <div class="profile-preview">
                    <?php if ($user_data['profile_image']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($user_data['profile_image']); ?>">
                    <?php else: ?>
                        <span><?php echo mb_substr(htmlspecialchars($user_data['user_name']), 0, 1); ?></span>
                    <?php endif; ?>
                </div>
                <input type="file" name="profile_pic" accept="image/*">
            </div>

            <label>USER NAME</label>
            <input type="text" name="user_name" value="<?php echo htmlspecialchars($user_data['user_name']); ?>" required>

            <label>E-MAIL ADDRESS</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>

            <button type="submit" class="save-btn">SAVE CHANGES</button>
        </form>
    </div>
</main>

</body>
</html>