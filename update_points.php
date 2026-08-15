<?php
session_start();
header('Content-Type: application/json');
require_once 'db_connect.php'; 

if (!isset($_SESSION['user_id'])) { 
    echo json_encode(['success' => false, 'message' => 'ログインが必要です']);
    exit; 
}

$data = json_decode(file_get_contents('php://input'), true);
$amount = (int)$data['amount']; 
// どのゲームからのリクエストかを受け取る（追加）
$game_type = isset($data['game_type']) ? $data['game_type'] : null;

try {
    // 1. メインの財布（トータルPT）を更新
    $stmt = $pdo->prepare("UPDATE wallets SET current_pt = current_pt + ? WHERE user_id = ? AND (current_pt + ? >= 0)");
    $stmt->execute([$amount, $_SESSION['user_id'], $amount]);
    
    // 2. ゲーム別ランキング用のスコアを更新（追加）
    // 勝利金（amountがプラス）の時だけ、その累計をランキングに反映させる
    if ($game_type && $amount > 0) {
        $sql = "INSERT INTO game_scores (user_id, game_type, score) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE score = score + VALUES(score)";
        $stmt_game = $pdo->prepare($sql);
        $stmt_game->execute([$_SESSION['user_id'], $game_type, $amount]);
    }
    
    // 最新のポイントを取得して返却
    $stmt_new = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt_new->execute([$_SESSION['user_id']]);
    $new_points = $stmt_new->fetchColumn();
    
    echo json_encode(['success' => true, 'new_points' => (int)$new_points]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}