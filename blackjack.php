<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$host = 'localhost'; $dbname = 'casino_db'; $user = 'root'; $pass = ''; 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $stmt = $pdo->prepare("SELECT current_pt FROM wallets WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $points = (int)$stmt->fetchColumn(); 
} catch (Exception $e) { $points = 0; }
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>BLACKJACK | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* --- 全体レイアウト：スクロール禁止の1画面設計 --- */
        main {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 20px;
            overflow: hidden;
            background: radial-gradient(circle, #006644 0%, #002d20 100%); /* カジノテーブルの緑 */
            box-sizing: border-box;
        }

        /* 持ち金と現在の賭け金表示（上部） */
        .game-info {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            color: #fcf6ba;
            font-family: 'Times New Roman', serif;
            font-size: 0.9em;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
        }

        /* --- ゲームテーブル（カード配置エリア） --- */
        .game-table {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            gap: 2px;
        }

        .hand {
            display: flex;
            gap: 8px;
            margin: 5px;
            min-height: 90px; /* カードサイズに合わせて調整 */
        }

        /* コンパクトなカードデザイン */
        .card {
            width: 60px;
            height: 90px;
            background: white;
            border-radius: 5px;
            border: 1px solid #333;
            color: black;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 4px;
            font-weight: bold;
            font-size: 1em;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.4);
            animation: dealCard 0.4s ease-out;
        }

        .card.red { color: #d40000; }

        .card.back {
            background: linear-gradient(45deg, #c5a059 25%, #a68443 25%, #a68443 50%, #c5a059 50%, #c5a059 75%, #a68443 75%, #a68443 100%);
            background-size: 15px 15px;
        }

        @keyframes dealCard {
            from { transform: translateY(-30vh); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .label {
            color: rgba(255,255,255,0.4);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 0.65em;
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            padding: 2px 10px;
        }

        .score { color: #fcf6ba; font-size: 1.1em; margin-left: 8px; }

        /* --- 結果表示（中央オーバーレイ） --- */
        .result-overlay {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 4em;
            font-weight: bold;
            color: #fcf6ba;
            text-shadow: 0 0 15px #c5a059, 0 0 30px rgba(0,0,0,1);
            z-index: 10;
            display: none;
            pointer-events: none; /* 下のボタンをクリック可能にする */
            white-space: nowrap;
        }

        /* --- 下部操作パネル --- */
        .controls {
            background: rgba(0,0,0,0.9);
            padding: 15px;
            border-top: 1px solid #c5a059;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 20; /* 結果表示より手前に */
        }

        /* クイックBETボタン */
        .bet-selector {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .bet-btn {
            background: rgba(0,0,0,0.5);
            border: 1px solid #c5a059;
            color: #c5a059;
            padding: 5px 12px;
            font-size: 0.75em;
            cursor: pointer;
            transition: 0.2s;
        }

        .bet-btn.active {
            background: #c5a059;
            color: black;
        }

        /* 入力欄（横幅いっぱい） */
        .bet-input-wrapper {
            width: 100%;
            max-width: 450px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #custom-bet {
            flex-grow: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #c5a059;
            color: white;
            padding: 8px;
            font-size: 1.1em;
            text-align: center;
            outline: none;
        }

        /* アクションボタン（DEAL, HIT, STAND） */
        .btn {
            padding: 10px 25px;
            border: 1px solid #c5a059;
            background: transparent;
            color: #c5a059;
            cursor: pointer;
            font-weight: bold;
            letter-spacing: 2px;
            transition: 0.3s;
        }

        .action-btn {
            font-size: 1.2em;
            padding: 12px 50px;
            border-radius: 50px;
        }

        .btn-hit {
            background: #c5a059 !important;
            color: black !important;
        }

        #action-area {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<main>
    <div class="game-info">
        <div>BALANCE: <span id="current-balance"><?php echo number_format($points); ?></span> PT</div>
        <div>BET: <span id="active-bet-val">100</span> PT</div>
    </div>

    <div class="game-table">
        <div id="result" class="result-overlay"></div>
        <div class="label">Dealer <span id="dealer-score" class="score"></span></div>
        <div id="dealer-hand" class="hand"></div>
        <div style="height: 30px;"></div>
        <div id="player-hand" class="hand"></div>
        <div class="label">Player <span id="player-score" class="score"></span></div>
    </div>

    <div class="controls">
        <div id="bet-area">
            <div class="bet-selector">
                <button class="bet-btn active" onclick="setBet(100, this)">100</button>
                <button class="bet-btn" onclick="setBet(500, this)">500</button>
                <button class="bet-btn" onclick="setBet(1000, this)">1,000</button>
                <button class="bet-btn" onclick="setBet(10000, this)">10,000</button>
            </div>
            
            <div class="bet-input-wrapper">
                <input type="number" id="custom-bet" placeholder="ENTER BET AMOUNT" 
                    oninput="manualBet(this.value)">
                <span style="color:#c5a059; font-weight:bold;">PT</span>
            </div>

            <button class="btn action-btn" onclick="startGame()">DEAL</button>
        </div>

        <div id="action-area" style="display:none; flex-direction: row; gap: 20px;">
            <button class="btn action-btn" onclick="stand()">STAND</button>
            <button class="btn action-btn btn-hit" onclick="hit()">HIT</button>
        </div>
    </div>
</main>

<script>
// --- 変数定義 ---
let deck = [];
let playerHand = [];
let dealerHand = [];
let gameOver = false;
let currentBet = 100; // デフォルトの賭け金
let userPoints = <?php echo $points; ?>; // PHPから初期ポイントを取得

// --- ベット操作関連（コンパクトUI対応） ---

// ボタンで金額を選択した時
function setBet(amount, btn) {
    currentBet = amount;
    // 手入力欄をクリア
    document.getElementById('custom-bet').value = '';
    // ボタンの見た目を切り替え
    document.querySelectorAll('.bet-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    updateBetDisplay();
}

// 自由入力欄に数字を打ち込んだ時
function manualBet(val) {
    let amount = parseInt(val);
    if (isNaN(amount) || amount < 0) amount = 0;
    
    currentBet = amount;
    // 全ボタンの選択状態を解除
    document.querySelectorAll('.bet-btn').forEach(b => b.classList.remove('active'));
    updateBetDisplay();
}

function updateBetDisplay() {
    document.getElementById('active-bet-val').innerText = currentBet.toLocaleString();
}

// --- ポイント通信関連 ---

async function updatePoints(amount) {
    try {
        const res = await fetch('update_points.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ amount: amount,game_type: 'blackjack' })
        });
        const data = await res.json();
        if (data.success) {
            userPoints = data.new_points;
            // 画面表示の更新
            document.getElementById('current-balance').innerText = userPoints.toLocaleString();
            // サイドバーとの同期（クラス名は環境に合わせて調整してください）
            const sidebarBalance = document.querySelector('.status-value.highlight');
            if (sidebarBalance) sidebarBalance.innerHTML = userPoints.toLocaleString() + ' <small>PT</small>';
        }
    } catch (e) {
        console.error("Point update error:", e);
    }
}

// --- ゲームコアロジック（スリム表示用） ---

function createDeck() {
    const suits = ['♠', '♥', '♦', '♣'], values = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'];
    deck = [];
    for (let s of suits) for (let v of values) deck.push({ suit: s, value: v });
    deck.sort(() => Math.random() - 0.5);
}

function getScore(hand) {
    let score = 0, aces = 0;
    for (let card of hand) {
        if (card.value === 'A') { aces++; score += 11; }
        else if (['J', 'Q', 'K'].includes(card.value)) score += 10;
        else score += parseInt(card.value);
    }
    while (score > 21 && aces > 0) { score -= 10; aces--; }
    return score;
}

function renderCard(card, isBack = false) {
    if (isBack) return `<div class="card back"></div>`;
    const isRed = card.suit === '♥' || card.suit === '♦';
    return `<div class="card ${isRed ? 'red' : ''}"><div>${card.value}</div><div style="align-self:center; font-size:1.2em">${card.suit}</div><div style="align-self:flex-end">${card.value}</div></div>`;
}

// --- ゲーム進行 ---

async function startGame() {
    if (currentBet <= 0) return alert("BET額を入力してください");
    if (userPoints < currentBet) return alert("ポイントが足りません");
    
    await updatePoints(-currentBet); // ベット分を引く
    
    createDeck();
    playerHand = [deck.pop(), deck.pop()];
    dealerHand = [deck.pop(), deck.pop()];
    gameOver = false;
    
    document.getElementById('result').style.display = 'none';
    document.getElementById('bet-area').style.display = 'none';
    document.getElementById('action-area').style.display = 'flex';
    updateDisplay(false);
}

function updateDisplay(showAll) {
    document.getElementById('player-hand').innerHTML = playerHand.map(c => renderCard(c)).join('');
    document.getElementById('player-score').innerText = getScore(playerHand);
    if (showAll) {
        document.getElementById('dealer-hand').innerHTML = dealerHand.map(c => renderCard(c)).join('');
        document.getElementById('dealer-score').innerText = getScore(dealerHand);
    } else {
        document.getElementById('dealer-hand').innerHTML = renderCard(dealerHand[0]) + renderCard(null, true);
        document.getElementById('dealer-score').innerText = "?";
    }
}

function hit() {
    playerHand.push(deck.pop());
    updateDisplay(false);
    if (getScore(playerHand) > 21) endGame('BUST');
}

async function stand() {
    while (getScore(dealerHand) < 17) dealerHand.push(deck.pop());
    const pScore = getScore(playerHand), dScore = getScore(dealerHand);
    if (dScore > 21 || pScore > dScore) endGame('WIN');
    else if (pScore < dScore) endGame('LOSE');
    else endGame('PUSH');
}

// ゲーム終了・配当反映
async function endGame(result) {
    gameOver = true;
    updateDisplay(true);
    
    const resEl = document.getElementById('result');
    resEl.innerText = result;
    resEl.style.display = 'block';
    
    if (result === 'WIN') await updatePoints(currentBet * 2);
    else if (result === 'PUSH') await updatePoints(currentBet);
    
    // 0.5秒後にBETエリア（DEALボタン）を再表示
    setTimeout(() => {
        document.getElementById('bet-area').style.display = 'flex';
        document.getElementById('action-area').style.display = 'none';
    }, 500);
}
</script>
</body>
</html>