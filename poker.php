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
    <title>POKER | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
<style>
    /* 全体背景 */
    body { 
        margin: 0; 
        background: radial-gradient(circle, #002d1a 0%, #000a05 100%); 
        color: white; 
        font-family: 'Georgia', 'Times New Roman', serif; 
    }

    .wrapper {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }

    main {
        flex: 1; /* 残りの幅を埋める */
        display: flex;
        flex-direction: column;
        justify-content: center; /* 縦の中央 */
        align-items: center;     /* 横の中央 */
        background: radial-gradient(circle, #004d33 0%, #001a11 100%);
        padding: 20px;
    }

    /* ポーカーテーブルのデザイン */
    .poker-table {
        width: 800px;
        height: 460px;
        background: radial-gradient(circle, #005f3f 0%, #003322 100%);
        border: 12px solid #3e2723;
        border-radius: 150px;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        padding: 30px;
        position: relative;
        box-shadow: 0 10px 20px rgba(0,0,0,0.5);
    }

    /* チップ表示（右上） */
    .chip-display {
        position: absolute; 
        top: 40px; 
        right: 60px;
        background: rgba(0,0,0,0.8); 
        padding: 10px 20px; 
        border: 1px solid #d4af37;
        border-radius: 10px; 
        font-size: 1.1em;
        color: #d4af37;
        font-weight: bold;
    }

    /* ログ表示（テーブルとボタンの間） */
    #action-log {
        margin: 20px 0;
        font-size: 1.2em;
        color: #ffe08a;
        font-weight: bold;
        text-shadow: 1px 1px 3px rgba(0,0,0,1);
        height: 1.5em;
    }

    /* カードのデザイン */
    @keyframes deal { from { opacity: 0; transform: translateY(-30px) rotate(-5deg); } to { opacity: 1; transform: translateY(0) rotate(0); } }
    .card {
        width: 75px; 
        height: 105px; 
        background: white; 
        color: #333;
        border-radius: 8px; 
        display: flex; 
        justify-content: center; 
        align-items: center;
        font-size: 1.4em; 
        font-weight: bold; 
        border: 1px solid #ccc;
        box-shadow: 3px 3px 10px rgba(0,0,0,0.5);
        animation: deal 0.4s ease-out forwards;
    }
    .card.hidden { 
        background: linear-gradient(135deg, #7b1f1f 25%, #4a1111 25%, #4a1111 50%, #7b1f1f 50%, #7b1f1f 75%, #4a1111 75%, #4a1111 100%);
        background-size: 10px 10px;
        border: 2px solid #fff;
        color: transparent; 
    }
    .card.red { color: #d32f2f; }

    /* コンテナ類 */
    .cards-row { display: flex; gap: 10px; min-height: 110px; justify-content: center; align-items: center; }
    .dealer-side, .player-side { display: flex; flex-direction: column; align-items: center; }
    .board { display: flex; justify-content: center; gap: 10px; height: 110px; position: relative; }
    
    .rank-display { height: 1.5em; font-size: 1.1em; color: #ffd700; font-weight: bold; margin: 5px 0; }
    .result-display {
        position: absolute;
        top: -40px;
        font-size: 3.5em; 
        font-weight: bold; 
        text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        z-index: 10;
    }

    /* --- テーブル下のボタンエリア --- */
    .controls-wrapper {
        width: 100%;
        max-width: 650px;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 10px;
    }

    /* メインのDEALボタン（豪華なゴールド） */
    .btn-gold-main {
        padding: 15px 60px;
        font-size: 24px;
        font-weight: bold;
        text-transform: uppercase;
        color: #000;
        background: linear-gradient(to bottom, #ffe08a 0%, #d4af37 50%, #b8860b 100%);
        border: 2px solid #fff;
        border-radius: 50px;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(0,0,0,0.6);
        transition: 0.3s;
    }
    .btn-gold-main:hover { transform: scale(1.05); filter: brightness(1.2); }

    /* 操作ボタンのグループ（横並び） */
    .action-group-top {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 20px;
    }

    /* 標準ボタン（黒×金） */
    .btn-poker {
        background: #1a1a1a;
        color: #d4af37;
        border: 2px solid #d4af37;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
        min-width: 100px;
    }
    .btn-poker:hover { background: #d4af37; color: #000; box-shadow: 0 0 15px #d4af37; }

    /* レイズ入力ボックス */
    .raise-container {
        display: flex;
        background: rgba(0,0,0,0.7);
        border: 2px solid #d4af37;
        border-radius: 8px;
        overflow: hidden;
    }
    .raise-container input {
        width: 80px;
        background: transparent;
        border: none;
        color: white;
        text-align: center;
        font-size: 1.1em;
        outline: none;
    }
    .btn-raise {
        background: #d4af37;
        border: none;
        color: #000;
        padding: 12px 20px;
        font-weight: bold;
        cursor: pointer;
    }

    /* フォールドボタン（赤系） */
    .btn-fold {
        width: 100%;
        background: linear-gradient(to bottom, #8b0000, #440000);
        color: #ffcccc;
        border: 1px solid #ff0000;
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        opacity: 0.8;
        transition: 0.3s;
    }
    .btn-fold:hover { opacity: 1; filter: brightness(1.2); }

</style>
</head>
<body>
    <div class="wrapper">
        <?php include('sidebar.php'); ?>
        <main>
            <div class="poker-table">
                <div class="chip-display" id="chip-status">CHIPS: <?php echo $points; ?> | BET: 0</div>

                <div class="dealer-side">
                    <div id="dealer-rank" class="rank-display"></div>
                    <div id="dealer-cards-container" class="cards-row"></div>
                </div>

                <div class="board">
                    <div id="game-result" class="result-display"></div>
                    <div id="community-cards" class="cards-row"></div>
                </div>

                <div class="player-side">
                    <div id="player-rank" class="rank-display"></div>
                    <div id="player-cards-container" class="cards-row"></div>
                </div>
            </div>

            <div id="action-log">WELCOME TO THE TABLE</div>

            <div class="controls-wrapper">
                <button id="btn-deal" class="btn-gold-main" onclick="startGame()">DEAL (BET 100)</button>

                <div id="game-actions" style="display:none;">
                    <div class="action-group-top">
                        <button class="btn-poker" onclick="call()">CALL</button>
                        <div class="raise-container">
                            <input type="number" id="raise-amount" value="100" min="50" step="50">
                            <button class="btn-raise" onclick="raise()">RAISE</button>
                        </div>
                        <button class="btn-poker" onclick="allIn()">ALL IN</button>
                    </div>
                    <button class="btn-fold" onclick="playerFold()">FOLD</button>
                </div>
            </div>
        </main>
    </div>

    <script>
        let deck = [];
        let playerHand = [];
        let dealerHand = [];
        let communityCards = [];
        let gamePhase = 0;
        let playerChips = <?php echo $points; ?>;
        let currentBet = 0;
        window.playerFolded = false;
        window.aiFolded = false;

        function initGame() {
            deck = [];
            const suits = ['♠', '♥', '♦', '♣'];
            for (let s of suits) {
                for (let n = 1; n <= 13; n++) deck.push({ n, s });
            }
            for (let i = deck.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [deck[i], deck[j]] = [deck[j], deck[i]];
            }
        }

        window.onload = initGame;

        function startGame() {
            if (playerChips < 100) { alert("チップ不足です！"); return; }
            
            document.getElementById('btn-deal').style.display = 'none';
            document.getElementById('game-actions').style.display = 'block';
            document.getElementById('game-result').style.display = 'none';

            playerChips -= 100;
            currentBet = 100;
            document.getElementById('chip-status').innerText = `持ちチップ: ${playerChips} | ベット: ${currentBet}`;

            initGame();
            gamePhase = 0;
            playerHand = [];
            dealerHand = [];
            communityCards = [];
            window.playerFolded = false;
            window.aiFolded = false;
            
            document.getElementById('dealer-cards-container').innerHTML = '';
            document.getElementById('player-cards-container').innerHTML = '';
            document.getElementById('community-cards').innerHTML = '';
            document.getElementById('dealer-rank').innerText = '';
            document.getElementById('player-rank').innerText = '';
            
            playerHand = [deck.pop(), deck.pop()];
            dealerHand = [deck.pop(), deck.pop()];
            
            playerHand.forEach(c => drawCardToBoard(c, 'player-cards-container', false));
            dealerHand.forEach(c => drawCardToBoard(c, 'dealer-cards-container', true));
            
            updateLog("ゲーム開始");
        }

        function updateLog(message) {
            document.getElementById('action-log').innerText = message;
        }

        function playerFold() {
            window.playerFolded = true;
            window.aiFolded = false;
            updateLog("プレイヤー: フォールド");
            checkFinalWinner();
        }

        function aiFold() {
            window.aiFolded = true;
            window.playerFolded = false;
            updateLog("AI: フォールド");
            checkFinalWinner();
        }

        function call() {
            if (gamePhase >= 4) return;
            updateLog("あなた: コール");
            nextPhase();
            setTimeout(aiThink, 600);
        }

        function raise() {
            const val = parseInt(document.getElementById('raise-amount').value);
            if (isNaN(val) || val <= 0) return;
            if (playerChips < val) { alert("チップが足りません"); return; }
            
            playerChips -= val;
            currentBet += val;
            document.getElementById('chip-status').innerText = `持ちチップ: ${playerChips} | ベット: ${currentBet}`;
            updateLog("あなた: レイズ " + val);
            nextPhase();
            setTimeout(aiThink, 600);
        }

        function allIn() {
            const val = playerChips;
            playerChips = 0;
            currentBet += val;
            document.getElementById('chip-status').innerText = `持ちチップ: ${playerChips} | ベット: ${currentBet}`;
            updateLog("あなた: オールイン！");
            nextPhase();
            setTimeout(aiThink, 600);
        }

        function nextPhase() {
            if (gamePhase >= 4) return;
            gamePhase++;
            if (gamePhase === 1) {
                for(let i=0; i<3; i++) {
                    let card = deck.pop();
                    communityCards.push(card);
                    drawCardToBoard(card, 'community-cards', false);
                }
            } else if (gamePhase <= 3) {
                let card = deck.pop();
                communityCards.push(card);
                drawCardToBoard(card, 'community-cards', false);
            } else {
                checkFinalWinner();
            }
        }

        function drawCardToBoard(card, containerId, isHidden) {
            const container = document.getElementById(containerId);
            const cardEl = document.createElement('div');
            cardEl.className = 'card' + (isHidden ? ' hidden' : '') + (card.s === '♥' || card.s === '♦' ? ' red' : '');
            if (!isHidden) {
                const rankMap = {1: 'A', 11: 'J', 12: 'Q', 13: 'K'};
                cardEl.innerText = `${card.s}${rankMap[card.n] || card.n}`;
            }
            container.appendChild(cardEl);
        }

        function evaluateHand(cards) {
            const counts = {};
            cards.forEach(c => counts[c.n] = (counts[c.n] || 0) + 1);
            const vals = Object.values(counts);
            const isFlush = cards.every(c => c.s === cards[0].s);
            let sorted = cards.map(c => c.n).sort((a, b) => a - b);
            let isStraight = sorted.every((n, i) => i === 0 || n === sorted[i-1] + 1);
            if (!isStraight && sorted.join(',') === '1,10,11,12,13') isStraight = true;
            if (isStraight && isFlush) return "ストレートフラッシュ";
            if (vals.includes(4)) return "フォーカード";
            if (vals.includes(3) && vals.includes(2)) return "フルハウス";
            if (isFlush) return "フラッシュ";
            if (isStraight) return "ストレート";
            if (vals.includes(3)) return "スリーカード";
            if (vals.filter(v => v === 2).length === 2) return "ツーペア";
            if (vals.includes(2)) return "ワンペア";
            return "ハイカード";
        }

        function getHandRank(cards) {
            const ranks = {"ハイカード":1, "ワンペア":2, "ツーペア":3, "スリーカード":4, "ストレート":5, "フラッシュ":6, "フルハウス":7, "フォーカード":8, "ストレートフラッシュ":9};
            return ranks[evaluateHand(cards)] || 0;
        }

        function getCombinations(arr, k) {
            if (k === 1) return arr.map(c => [c]);
            let combs = [];
            for (let i = 0; i < arr.length - k + 1; i++) {
                let head = arr.slice(i, i + 1);
                let tailcombs = getCombinations(arr.slice(i + 1), k - 1);
                for (let j = 0; j < tailcombs.length; j++) combs.push(head.concat(tailcombs[j]));
            }
            return combs;
        }

        function findBestHand(sevenCards) {
            const all = getCombinations(sevenCards, 5);
            let maxRank = 0;
            let bestHandName = "";
            all.forEach(h => {
                let name = evaluateHand(h);
                let rank = getHandRank(h);
                if (rank > maxRank) {
                    maxRank = rank;
                    bestHandName = name;
                }
            });
            return { maxRank, handName: bestHandName };
        }

        function checkFinalWinner() {
            const resEl = document.getElementById('game-result');
            const pRank = document.getElementById('player-rank');
            const aRank = document.getElementById('dealer-rank');
            const dealBtn = document.getElementById('btn-deal');
            const actionsArea = document.getElementById('game-actions');

            const dealerContainer = document.getElementById('dealer-cards-container');
            if (dealerContainer) {
                dealerContainer.innerHTML = '';
                dealerHand.forEach(c => drawCardToBoard(c, 'dealer-cards-container', false));
            }

            let delta = 0;
            let resultText = "";
            let resultColor = "#ffffff";

            if (window.aiFolded) {
                resultText = "WIN (AI FOLD)";
                resultColor = "#ffd700";
                delta = currentBet;
            } else if (window.playerFolded) {
                resultText = "LOSE (FOLD)";
                resultColor = "#ff4444";
                delta = -currentBet;
            } else {
                const pBest = findBestHand([...playerHand, ...communityCards]);
                const aBest = findBestHand([...dealerHand, ...communityCards]);
                pRank.innerText = pBest.handName;
                aRank.innerText = aBest.handName;
                if (pBest.maxRank > aBest.maxRank) {
                    resultText = "WIN";
                    resultColor = "#ffd700";
                    delta = currentBet;
                } else if (pBest.maxRank < aBest.maxRank) {
                    resultText = "LOSE";
                    resultColor = "#ff4444";
                    delta = -currentBet;
                } else {
                    resultText = "DRAW";
                    delta = 0;
                }
            }

            resEl.innerText = resultText;
            resEl.style.color = resultColor;
            resEl.style.display = "block";
            actionsArea.style.display = 'none';
            dealBtn.style.display = 'inline-block';
            dealBtn.innerText = "DEAL (BET 100)";
            dealBtn.onclick = () => location.reload();

            updateServerPointsOnly(delta); 
        }

        function aiThink() {
            if (gamePhase >= 4 || window.playerFolded || window.aiFolded) return;
            const aBest = findBestHand([...dealerHand, ...communityCards]);
            if (aBest.maxRank >= 2 || Math.random() > 0.4) {
                if (Math.random() > 0.8) {
                    updateBet(100);
                    updateLog("AI: レイズ");
                } else {
                    updateLog("AI: コール");
                }
            } else {
                aiFold();
            }
        }

        function updateBet(amount) {
            currentBet += amount;
            document.getElementById('chip-status').innerText = `持ちチップ: ${playerChips} | ベット: ${currentBet}`;
        }

        function updateServerPointsOnly(amount) {
            fetch('update_points.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ amount: amount, game_type: 'poker' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    playerChips = data.new_points;
                    document.getElementById('chip-status').innerText = `持ちチップ: ${playerChips}`;
                }
            });
        }
    </script>

</body>
</html>