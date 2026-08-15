<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>REGISTRATION | THE GOLDEN RATIO</title>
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
        .signup-container { 
            background: rgba(1, 50, 32, 0.95); 
            width: 420px; 
            padding: 40px; 
            border-radius: 5px; 
            border: 1px solid #c5a059; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.7); 
            text-align: center;
        }
        
        /* ロゴ：THE GOLDEN RATIO */
        .logo {
            font-size: 2em;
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
        .bonus-text { 
            font-size: 0.8em; 
            color: #fcf6ba; 
            letter-spacing: 2px;
            margin-bottom: 25px;
            text-transform: uppercase;
            border-bottom: 1px solid #c5a059;
            display: inline-block;
            padding-bottom: 5px;
        }
        
        form { text-align: left; }
        label { 
            display: block; 
            margin-top: 15px; 
            font-weight: bold; 
            font-size: 0.75em; 
            color: #c5a059;
            letter-spacing: 1px;
        }
        
        .name-row { display: flex; gap: 15px; }
        .name-row div { flex: 1; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            margin-top: 5px; 
            border-radius: 0px; 
            border: 1px solid #333; 
            background: #f4f4f4; 
            box-sizing: border-box; 
            font-size: 14px;
            font-family: sans-serif; /* 入力文字は読みやすく */
        }
        
        button { 
            width: 100%; 
            background: #c5a059; 
            color: white; 
            padding: 15px; 
            border: none; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 1.1em; 
            margin-top: 30px; 
            letter-spacing: 2px;
            transition: 0.4s; 
        }
        button:hover { 
            background: #a68443;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.5);
        }
        .link { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            color: #c5a059; 
            text-decoration: none; 
            font-size: 0.8em; 
        }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="logo">The Golden Ratio</div>
        <p class="bonus-text">Get 10,000pt Bonus upon Registration</p>
        
        <form action="register_process.php" method="POST">
            <div class="name-row">
                <div>
                    <label>SURNAME (姓)</label>
                    <input type="text" name="last_name" placeholder="Tanaka" required>
                </div>
                <div>
                    <label>GIVEN NAME (名)</label>
                    <input type="text" name="first_name" placeholder="Taro" required>
                </div>
            </div>

            <label>USER NAME (ゲーム内表示名)</label>
            <input type="text" name="user_name" placeholder="Nickname" required>

            <label>E-MAIL ADDRESS</label>
            <input type="email" name="email" placeholder="example@mail.com" required>

            <label>PASSWORD</label>
            <input type="password" name="password" placeholder="Min. 8 characters" required>

            <button type="submit">CREATE ACCOUNT</button>
        </form>
        
        <a href="index.php" class="link">Already have an account? Login here</a>
    </div>
</body>
</html>