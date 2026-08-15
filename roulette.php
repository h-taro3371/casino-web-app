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
    <title>ROULETTE | THE GOLDEN RATIO</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* bodyのoverflow: hiddenは外す（スクロールが必要になる可能性があるため） */
        body { 
            margin: 0; 
            background: radial-gradient(circle, #004d33 0%, #001a11 100%); 
            color: white; 
            font-family: 'Georgia', serif; 
        }

        /* 既存の .wrapper を活用し、メインエリアを最適化 */
        .wrapper { 
            display: flex; 
            width: 100%; 
            min-height: 100vh; 
        }

        main {
            flex: 1; /* サイドバー以外の残りの幅をすべて使う */
            display: flex;
            flex-direction: column;
            justify-content: center; /* 縦方向中央 */
            align-items: center;     /* 横方向中央 */
            padding: 20px;
        }

        /* ステータスバーをより洗練されたカードデザインに */
        .status-bar-inline {
            width: 90%;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid #c5a059;
            padding: 40px 30px;
            display: flex;
            justify-content: space-between; /* 左右に配置 */
            border-radius: 8px;
            color: #fcf6ba;
            font-size: 1.1em;
            margin-bottom: 30px;
        }

        .nav-logo { font-size: 1.5em; font-weight: bold; color: #c5a059; margin-bottom: 30px; }
        .nav-links a { display: block; color: white; text-decoration: none; padding: 10px 0; }
        .nav-links a.active { color: #c5a059; font-weight: bold; }
        .game-area.game-area { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 30px; 
            width: 100%;
            margin-bottom: 20px;
        }

        .wheel-container { position: relative; width: 350px; height: 350px; }

        .roulette-container {
            width: 100%;
            max-width: 900px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        #roulette-wheel { 
            width: 100%; height: 100%; border-radius: 50%; border: 15px solid #333;
            /* 背景の開始位置を 0deg (真上) に固定 */
            background: conic-gradient(from -9.78deg, 
                #008000 0deg 9.72deg, #d40000 9.72deg 19.44deg, #111 19.44deg 29.16deg, #d40000 29.16deg 38.88deg, #111 38.88deg 48.6deg,
                #d40000 48.6deg 58.32deg, #111 58.32deg 68.04deg, #d40000 68.04deg 77.76deg, #111 77.76deg 87.48deg, #d40000 87.48deg 97.2deg,
                #111 97.2deg 106.92deg, #d40000 106.92deg 116.64deg, #111 116.64deg 126.36deg, #d40000 126.36deg 136.08deg, #111 136.08deg 145.8deg,
                #d40000 145.8deg 155.52deg, #111 155.52deg 165.24deg, #d40000 165.24deg 174.96deg, #111 165.24deg 184.68deg, #d40000 184.68deg 194.4deg,
                #111 194.4deg 204.12deg, #d40000 204.12deg 213.84deg, #111 213.84deg 223.56deg, #d40000 223.56deg 233.28deg, #111 233.28deg 243deg,
                #d40000 243deg 252.72deg, #111 252.72deg 262.44deg, #d40000 262.44deg 272.16deg, #111 272.16deg 281.88deg, #d40000 281.88deg 291.6deg,
                #111 291.6deg 301.32deg, #d40000 301.32deg 311.04deg, #111 311.04deg 320.76deg, #d40000 320.76deg 330.48deg, #111 330.48deg 340.2deg,
                #d40000 340.2deg 349.92deg, #111 349.92deg 360deg
            );
            position: relative; box-shadow: 0 0 50px rgba(0,0,0,0.8);
            transition: transform 4s cubic-bezier(0.15, 0, 0.2, 1);
        }

        #ball-track {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            z-index: 15;
            transition: transform 4s cubic-bezier(0.15, 0, 0.2, 1);
        }

        .ball {
            position: absolute; width: 14px; height: 14px; background: radial-gradient(circle, #fff, #ccc);
            border-radius: 50%; top: 18px; left: 50%; transform: translateX(-50%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.5);
            transition: top 4s cubic-bezier(0.15, 0, 0.2, 1);
        }

        /* roulette.php の 73行目付近を修正 */
        .wheel-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 62%;
            height: 62%;
            background: #222;
            border-radius: 50%;
            border: 5px solid #444;
            z-index: 5; /* ホイールより少し上 */
        }

        /* 新しく #wheel-result のスタイルを定義 */
        #wheel-result {
            position: absolute;
            top: 54%;
            left: 54%;
            /* translate(-50%, -50%) で「最初からのズレ」を完全に解消 */
            transform: translate(-50%, -50%); 
            
            font-size: 3.5em;
            color: gold;
            font-weight: bold;
            z-index: 20; /* ボールやセンターよりも手前に表示 */
            pointer-events: none; /* クリック操作を邪魔しない */
        }

        .wheel-number {
            position: absolute; width: 100%; height: 100%; text-align: center;
            font-weight: bold; font-size: 14px; padding-top: 10px; color: white;
            transform-origin: center;
        }

        .betting-board { display: grid; grid-template-columns: 50px repeat(12, 45px); grid-template-rows: repeat(3, 45px) 40px 40px; gap: 2px; background: #c5a059; padding: 5px; border-radius: 8px; }
        .cell { background: #006644; color: white; display: flex; justify-content: center; align-items: center; position: relative; cursor: pointer; font-weight: bold; font-size: 1em; }
        .cell.red { background-color: #d40000 !important; }
        .cell.black { background-color: #111 !important; }
        .cell.zero { grid-row: 1 / span 3; background-color: #008000 !important; font-size: 1.8em; }
        .cell.outside { background-color: #005533; font-size: 0.8em; }
        .chip-badge { position: absolute; width: 22px; height: 22px; background: gold; color: black; border-radius: 50%; font-size: 9px; display: flex; justify-content: center; align-items: center; border: 1px solid #333; font-weight: bold; bottom: 1px; right: 1px; }

        .controls { margin-top: 15px; display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .chip-selector { display: flex; gap: 8px; }
        .chip { width: 45px; height: 45px; border-radius: 50%; border: 2px dashed white; display: flex; justify-content: center; align-items: center; cursor: pointer; font-weight: bold; font-size: 0.8em; }
        .chip.active { transform: scale(1.1); border: 3px solid gold; }
        .c100 { background: #1e88e5; } .c500 { background: #e53935; } .c1000 { background: #43a047; }
        .c5000 { background: #fb8c00; } .c10000 { background: #8e24aa; } .c50000 { background: #3949ab; }
        .spin-btn { background: #c5a059; color: black; border: none; padding: 10px 60px; border-radius: 50px; font-size: 1.4em; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

    <div class="wrapper">
    <?php include('sidebar.php'); ?>

    <main>
        <div class="status-bar-inline">
            <div>POSSESSION: <span id="current-balance"><?php echo number_format($points); ?></span> PT</div>
            <div id="status-message" style="font-weight: bold; letter-spacing: 2px;">PLACE YOUR BETS</div>
            <div>CURRENT BET: <span id="total-bet-display">0</span> PT</div>
        </div>

        <div class="game-area">
            <div class="wheel-container">
                <div id="roulette-wheel">
                    <div class="wheel-center"></div> 
                </div>

                <div id="wheel-result">?</div>

                <div id="ball-track">
                    <div id="roulette-ball" class="ball"></div>
                </div>
            </div>

            <div class="betting-board" id="board"></div>
        </div>

        <div class="controls">
            <div class="chip-selector">
                <div class="chip c100 active" onclick="selectChip(100, this)">100</div>
                <div class="chip c500" onclick="selectChip(500, this)">500</div>
                <div class="chip c1000" onclick="selectChip(1000, this)">1K</div>
                <div class="chip c5000" onclick="selectChip(5000, this)">5K</div>
                <div class="chip c10000" onclick="selectChip(10000, this)">10K</div>
                <div class="chip c50000" onclick="selectChip(50000, this)">50K</div>
            </div>
            <div style="display: flex; gap: 20px;">
                <button onclick="clearBets()" style="background: none; border: 1px solid #c5a059; color: #c5a059; padding: 8px 30px; cursor: pointer;">CLEAR</button>
                <button class="spin-btn" id="spin-button" onclick="spinWheel()">SPIN</button>
            </div>
        </div>
    </main>
</div>

<script>
let userPoints = <?php echo $points; ?>;
let selectedAmount = 100;
let bets = {};
let totalBet = 0;
let wheelRotation = 0;
let ballRotation = 0;

const redNumbers = [1,3,5,7,9,12,14,16,18,19,21,23,25,27,30,32,34,36];
const wheelLayout = [0, 32, 15, 19, 4, 21, 2, 25, 17, 34, 6, 27, 13, 36, 11, 30, 8, 23, 10, 5, 24, 16, 33, 1, 20, 14, 31, 9, 22, 18, 29, 7, 28, 12, 35, 3, 26];

window.onload = () => {
    createBoard();
    setupWheel();
};

function setupWheel() {
    const wheel = document.getElementById('roulette-wheel');
    wheelLayout.forEach((num, i) => {
        // 【修正】現在の境界線からさらに 4.86度 反時計回り（マイナス）にずらす
        const angle = i * (360 / 37) - 4.86; 
        const el = document.createElement('div');
        el.className = 'wheel-number';
        el.style.transform = `rotate(${angle}deg)`;
        el.innerText = num;
        wheel.appendChild(el);
    });

    const ball = document.getElementById('roulette-ball');
    ball.style.transformOrigin = `50% 172px`; 
}

async function spinWheel() {
    if (totalBet === 0) return alert("ベットしてください");
    const spinBtn = document.getElementById('spin-button');
    spinBtn.disabled = true;
    
    await syncPoints(-totalBet);

    const winNum = Math.floor(Math.random() * 37);
    const index = wheelLayout.indexOf(winNum); 
    const segmentAngle = 360 / 37; // 1マスの角度 (約9.7297度)

    const wheel = document.getElementById('roulette-wheel');
    const ballTrack = document.getElementById('ball-track');
    const ball = document.getElementById('roulette-ball');

    // 1. ホイールの回転
    const currentWheelAngle = wheelRotation % 360;
    
    // 【修正ポイント】
    // (index * segmentAngle) だけだと「マスの左端」を目指してしまいます。
    // そこに segmentAngle / 2 を足すことで、マスの「真ん中」に合わせます。
    const targetWheelAngle = (index * segmentAngle); 
    
    // 1440度は4回転分（演出用）。
    // ここで targetWheelAngle を引く際、微調整値（-4.86など）を一旦消して
    // シンプルに「(インデックス * 角度) + 半分」にすると計算が狂いません。
    const wheelDiff = 1440 + (360 - currentWheelAngle) - (targetWheelAngle);
    wheelRotation += wheelDiff;

    // 2. ボールの回転（常に真上で止まるように制御）
    const currentBallAngle = ballRotation % 360;
    const ballDiff = 2160 + (currentBallAngle < 0 ? (360 + (currentBallAngle % 360)) : (currentBallAngle % 360));
    ballRotation -= ballDiff; 

    // アニメーション適用
    wheel.style.transform = `rotate(${wheelRotation}deg)`;
    ballTrack.style.transform = `rotate(${ballRotation}deg)`;
    ball.style.top = "18px"; 

    document.getElementById('status-message').innerText = "RACING...";
    document.getElementById('wheel-result').innerText = "?";

    setTimeout(() => { ball.style.top = "55px"; }, 3000);

    setTimeout(async () => {
        document.getElementById('wheel-result').innerText = winNum;
        let win = calculateWin(winNum);
        if (win > 0) {
            document.getElementById('status-message').innerText = `WIN: ${winNum} (+${win} PT)`;
            await syncPoints(win);
        } else {
            document.getElementById('status-message').innerText = `LOSE: ${winNum}`;
        }
        spinBtn.disabled = false;
        totalBet = 0; bets = {};
        updateUI();
    }, 4500);
}

function createBoard() {
    const board = document.getElementById('board');
    addCell(board, '0', 'zero', 1, '1 / span 3');
    for (let i = 1; i <= 36; i++) {
        const col = Math.floor((i - 1) / 3) + 2;
        const row = 3 - ((i - 1) % 3);
        addCell(board, i, redNumbers.includes(i) ? 'red' : 'black', col, row);
    }
    addCell(board, '1-12', 'outside', '2 / span 4', 4, '1st 12');
    addCell(board, '13-24', 'outside', '6 / span 4', 4, '2nd 12');
    addCell(board, '25-36', 'outside', '10 / span 4', 4, '3rd 12');
    addCell(board, '1-18', 'outside', '2 / span 2', 5, 'LOW');
    addCell(board, 'EVEN', 'outside', '4 / span 2', 5, 'EVEN');
    addCell(board, 'RED', 'outside red', '6 / span 2', 5, 'RED');
    addCell(board, 'BLACK', 'outside black', '8 / span 2', 5, 'BLACK');
    addCell(board, 'ODD', 'outside', '10 / span 2', 5, 'ODD');
    addCell(board, '19-36', 'outside', '12 / span 2', 5, 'HIGH');
}

function addCell(parent, id, classes, col, row, label = null) {
    const div = document.createElement('div');
    div.className = `cell ${classes}`; div.id = `cell-${id}`;
    div.innerText = label !== null ? label : id;
    div.style.gridColumn = col; div.style.gridRow = row;
    div.onclick = () => {
        if (userPoints < totalBet + selectedAmount) return alert("PT不足");
        bets[id] = (bets[id] || 0) + selectedAmount;
        totalBet += selectedAmount;
        updateUI();
    };
    parent.appendChild(div);
}

function selectChip(val, el) {
    selectedAmount = val;
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
}

function updateUI() {
    document.getElementById('total-bet-display').innerText = totalBet.toLocaleString();
    document.getElementById('current-balance').innerText = userPoints.toLocaleString();
    document.querySelectorAll('.chip-badge').forEach(b => b.remove());
    for (let id in bets) {
        if (bets[id] > 0) {
            const cell = document.getElementById(`cell-${id}`);
            const badge = document.createElement('div');
            badge.className = 'chip-badge';
            badge.innerText = bets[id] >= 1000 ? (bets[id]/1000) + 'k' : bets[id];
            cell.appendChild(badge);
        }
    }
}

function clearBets() { bets = {}; totalBet = 0; updateUI(); }

async function syncPoints(amount) {
    const res = await fetch('update_points.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ amount: amount,game_type: 'roulette' }) });
    const data = await res.json();
    if (data.success) { userPoints = data.new_points; updateUI(); }
}

function calculateWin(num) {
    let win = 0;
    if (bets[num]) win += bets[num] * 36;
    if (bets['RED'] && redNumbers.includes(num)) win += bets['RED'] * 2;
    if (bets['BLACK'] && !redNumbers.includes(num) && num !== 0) win += bets['BLACK'] * 2;
    if (bets['EVEN'] && num !== 0 && num % 2 === 0) win += bets['EVEN'] * 2;
    if (bets['ODD'] && num !== 0 && num % 2 !== 0) win += bets['ODD'] * 2;
    if (bets['1-18'] && num >= 1 && num <= 18) win += bets['1-18'] * 2;
    if (bets['19-36'] && num >= 19 && num <= 36) win += bets['19-36'] * 2;
    if (bets['1-12'] && num >= 1 && num <= 12) win += bets['1-12'] * 3;
    if (bets['13-24'] && num >= 13 && num <= 24) win += bets['13-24'] * 3;
    if (bets['25-36'] && num >= 25 && num <= 36) win += bets['25-36'] * 3;
    return win;
}
</script>
</body>
</html>