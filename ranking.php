<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 
// 表示するランキングの種類を取得（デフォルトはtotal）
$type = isset($_GET['type']) ? $_GET['type'] : 'total';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // 自分の最新ポイントを取得（サイドバー用）
    $stmt_my = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt_my->execute([$_SESSION['user_id']]);
    $points = $stmt_my->fetchColumn();

    // --- ランキングデータの取得 ---
    if ($type === 'total') {
        // トータルランキング（walletsテーブルを使用）
        $sql = "SELECT u.id, u.user_name, u.profile_image, w.current_pt as score 
                FROM users u JOIN wallets w ON u.id = w.user_id ORDER BY w.current_pt DESC LIMIT 10";
        $rankers = $pdo->query($sql)->fetchAll();

        // 自分の順位とスコア
        $stmt_my_rank = $pdo->prepare("SELECT COUNT(*) + 1 FROM wallets WHERE current_pt > ?");
        $stmt_my_rank->execute([$points]);
        $my_rank = $stmt_my_rank->fetchColumn();
        $my_score = $points;
    } else {
        // ゲーム別ランキング（game_scoresテーブルを想定。なければwalletsを基準にシミュレート）
        // ※ 本来は各ゲーム終了時にこのテーブルを更新する処理が必要です。
        $sql = "SELECT u.id, u.user_name, u.profile_image, g.score 
                FROM users u JOIN game_scores g ON u.id = g.user_id 
                WHERE g.game_type = ? ORDER BY g.score DESC LIMIT 10";
        $stmt_game = $pdo->prepare($sql);
        $stmt_game->execute([$type]);
        $rankers = $stmt_game->fetchAll();

        // 自分のゲーム別順位とスコア
        $stmt_my_score = $pdo->prepare("SELECT score FROM game_scores WHERE user_id = ? AND game_type = ?");
        $stmt_my_score->execute([$_SESSION['user_id'], $type]);
        $my_score = $stmt_my_score->fetchColumn() ?: 0;

        $stmt_my_rank = $pdo->prepare("SELECT COUNT(*) + 1 FROM game_scores WHERE game_type = ? AND score > ?");
        $stmt_my_rank->execute([$type, $my_score]);
        $my_rank = $stmt_my_rank->fetchColumn();
    }

    // 上位10名に自分が含まれているか判定
    $in_top10 = false;
    foreach ($rankers as $r) {
        if ($r['id'] == $_SESSION['user_id']) $in_top10 = true;
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>RANKING | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .ranking-container { width: 100%; max-width: 900px; background: rgba(0, 0, 0, 0.7); border: 1px solid #c5a059; padding: 30px; margin: 0 auto; box-shadow: 0 0 30px rgba(0,0,0,0.5); max-height: 70vh;    /* 画面の高さの70%までに制限 */
    overflow-y: auto;    /* 縦方向にスクロールを許可 */ }
        
        /* タブボタン */
        .rank-tabs { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
        .tab-btn { 
            background: transparent; border: 1px solid #c5a059; color: #c5a059; 
            padding: 12px 25px; cursor: pointer; font-family: 'Georgia', serif; transition: 0.3s;
            letter-spacing: 2px;
        }
        .tab-btn.active { background: #c5a059; color: black; font-weight: bold; }
        .tab-btn:hover { background: rgba(197, 160, 89, 0.2); }

        table { width: 100%; border-collapse: collapse; }
        th { border-bottom: 2px solid #c5a059; color: #c5a059; padding: 15px; text-align: left; font-size: 0.9em; letter-spacing: 2px; }
        td { padding: 15px; border-bottom: 1px solid rgba(197, 160, 89, 0.1); vertical-align: middle; }
        
        .player-info { display: flex; align-items: center; gap: 15px; }
        .mini-photo { 
            width: 45px; height: 45px; border-radius: 50%; border: 2px solid #c5a059; 
            overflow: hidden; display: flex; justify-content: center; align-items: center; background: #002d20; 
        }
        .mini-photo img { width: 100%; height: 100%; object-fit: cover; }
        
        .rank-num { font-style: italic; font-size: 1.3em; width: 50px; font-weight: bold; }
        .rank-1 { color: #fcf6ba; text-shadow: 0 0 10px #c5a059; }
        .rank-2 { color: #e0e0e0; }
        .rank-3 { color: #cd7f32; }
        .pt-val { text-align: right; color: #fcf6ba; font-weight: bold; font-size: 1.1em; }

        /* ランク外の自分用スタイル */
        .my-rank-row { background: rgba(197, 160, 89, 0.2) !important; border-top: 2px solid #c5a059; }

        /* スクロールバーのデザインをおしゃれにする（任意） */
        .ranking-container::-webkit-scrollbar {
            width: 8px;
        }
        .ranking-container::-webkit-scrollbar-track {
            background: #001a11;
        }
        .ranking-container::-webkit-scrollbar-thumb {
            background: #c5a059;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<main>
    <h1 style="text-align:center; color:#c5a059; letter-spacing:8px; margin-bottom:40px;">WORLD RANKINGS</h1>

    <div class="rank-tabs">
        <button onclick="location.href='ranking.php?type=total'" class="tab-btn <?php echo $type=='total'?'active':''; ?>">TOTAL</button>
        <button onclick="location.href='ranking.php?type=poker'" class="tab-btn <?php echo $type=='poker'?'active':''; ?>">POKER</button>
        <button onclick="location.href='ranking.php?type=blackjack'" class="tab-btn <?php echo $type=='blackjack'?'active':''; ?>">BLACKJACK</button>
        <button onclick="location.href='ranking.php?type=roulette'" class="tab-btn <?php echo $type=='roulette'?'active':''; ?>">ROULETTE</button>
    </div>
    
    <div class="ranking-container">
        <table>
            <thead>
                <tr>
                    <th>RANK</th>
                    <th>PLAYER</th>
                    <th style="text-align: right;">SCORE</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($rankers as $row): 
                    $is_me = ($row['id'] == $_SESSION['user_id']);
                    $rank_class = ($i <= 3) ? "rank-$i" : "";
                ?>
                <tr style="<?php echo $is_me ? 'background: rgba(197, 160, 89, 0.15);' : ''; ?>">
                    <td class="rank-num <?php echo $rank_class; ?>"><?php echo $i; ?></td>
                    <td>
                        <div class="player-info">
                            <div class="mini-photo">
                                <?php if (!empty($row['profile_image'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($row['profile_image']); ?>">
                                <?php else: ?>
                                    <span style="color:#c5a059; font-size: 1.2em;"><?php echo mb_substr(htmlspecialchars($row['user_name']), 0, 1); ?></span>
                                <?php endif; ?>
                            </div>
                            <span style="<?php echo $is_me ? 'color:#fcf6ba; font-weight:bold;' : ''; ?>">
                                <?php echo htmlspecialchars($row['user_name']); ?>
                                <?php if($is_me) echo " <small>(YOU)</small>"; ?>
                            </span>
                        </div>
                    </td>
                    <td class="pt-val"><?php echo number_format($row['score']); ?> <small>PT</small></td>
                </tr>
                <?php $i++; endforeach; ?>

                <?php if (!$in_top10): ?>
                <tr class="my-rank-row">
                    <td class="rank-num"><?php echo $my_rank; ?></td>
                    <td>
                        <div class="player-info">
                            <div class="mini-photo">
                                <?php 
                                // セッション情報とDBから自分の最新データを取得
                                $stmt_me = $pdo->prepare("SELECT profile_image, user_name FROM users WHERE id = ?");
                                $stmt_me->execute([$_SESSION['user_id']]);
                                $me = $stmt_me->fetch();
                                if (!empty($me['profile_image'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($me['profile_image']); ?>">
                                <?php else: ?>
                                    <span style="color:#c5a059;"><?php echo mb_substr(htmlspecialchars($me['user_name']), 0, 1); ?></span>
                                <?php endif; ?>
                            </div>
                            <span style="color:#fcf6ba; font-weight:bold;">
                                <?php echo htmlspecialchars($me['user_name']); ?> <small>(YOU)</small>
                            </span>
                        </div>
                    </td>
                    <td class="pt-val"><?php echo number_format($my_score); ?> <small>PT</small></td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>