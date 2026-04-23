<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>雲端追思紀念堂</title>
    <style>
        body {
            background-color: #1a1a1a;
            color: #d4af37;
            font-family: "Microsoft JhengHei", sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh; /* 改成最小高度，內容多時可捲動 */
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .altar {
            text-align: center;
            border: 3px solid #d4af37;
            padding: 20px;
            background: linear-gradient(to bottom, #333, #000);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
            border-radius: 10px;
            width: 100%;
            max-width: 350px; /* 限制最大寬度，電腦看不會太寬，手機看會自動縮 */
        }

        .photo-frame {
            width: 100%;
            max-width: 180px; /* 稍微縮小照片，適配手機 */
            height: 220px;
            border: 6px solid #000;
            outline: 2px solid #d4af37;
            margin: 0 auto 15px;
            background-color: #444;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%);
        }

        .name-plate {
            font-size: 20px; /* 手機版字體稍微縮小 */
            font-weight: bold;
            margin-bottom: 20px;
            letter-spacing: 3px;
        }

        /* 香爐部分 */
        .incense-burner {
            position: relative;
            width: 80px;
            height: 40px;
            background: #555;
            border-radius: 0 0 40px 40px;
            margin: 40px auto 15px;
            border-top: 4px solid #888;
        }

        .incense-stick {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 50px;
            background: #8b4513;
            display: none;
        }

        .incense-stick::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #ff4500;
            box-shadow: 0 0 5px #ff4500;
        }

        .smoke {
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 18px;
            display: none;
            animation: rise 3s infinite ease-out;
        }

        @keyframes rise {
            0% { transform: translate(-50%, 0) scale(1); opacity: 0.5; }
            100% { transform: translate(-50%, -40px) scale(2); opacity: 0; }
        }

        button {
            padding: 12px 30px;
            font-size: 16px;
            background-color: #d4af37;
            color: black;
            border: none;
            cursor: pointer;
            border-radius: 25px; /* 圓角按鈕在手機上更有現代感 */
            font-weight: bold;
            width: 80%; /* 手機上按鈕寬一點比較好按 */
        }

        .message {
            margin-top: 15px;
            font-size: 14px;
            font-style: italic;
            height: 20px;
        }
    </style>
</head>
<body>

    <div class="altar">
        <div class="photo-frame">
            <img src="https://scontent.ftpe8-2.fna.fbcdn.net/v/t1.15752-9/671115529_2511190419335111_2155839893994191218_n.jpg?stp=dst-jpg_s960x960_tt6&_nc_cat=103&ccb=1-7&_nc_sid=9f807c&_nc_ohc=5PMj-peqYYUQ7kNvwGYaCZc&_nc_oc=AdrkDY6hCirsYTI0JiHYOT9LtLTQ17i0WwliL6XDWPJzimNG2trTyh6Q9OzgXKDwzsg&_nc_zt=23&_nc_ht=scontent.ftpe8-2.fna&_nc_ss=7b2a8&oh=03_Q7cD5AE0Z3-yt7bSRDCsLgYoKqZbEW84D4D7J-hh6ENXKLPk_A&oe=69EF97A5" alt="遺照">
        </div>
        
        <div class="name-plate">【 陳公宥軍 之 靈 位 】</div>

        <div class="incense-burner">
            <div id="stick" class="incense-stick"></div>
            <div id="smoke" class="smoke">♨</div>
        </div>

        <div class="controls">
            <button onclick="burnIncense()">點香膜拜</button>
        </div>
        
        <div id="msg" class="message"></div>
    </div>

    <script>
        function burnIncense() {
            const stick = document.getElementById('stick');
            const smoke = document.getElementById('smoke');
            const msg = document.getElementById('msg');

            stick.style.display = 'block';
            smoke.style.display = 'block';
            
            msg.innerText = "已上香，願生者平安，逝者安息。";

            setTimeout(() => {
                stick.style.display = 'none';
                smoke.style.display = 'none';
                msg.innerText = "";
            }, 10000);
        }
    </script>

</body>
</html>