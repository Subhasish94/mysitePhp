<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Coming Soon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
            background: #0f0f0f;
            color: #00ffcc;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-align: center;
            flex-direction: column;
            padding: 10px;
        }

        .logo img {
            width: 150px;
            height: auto;
        }

        .logo {
            border-radius: 20px;
            background: #00ffff;
            padding: 10px;
            margin-bottom: 20px;
            background: #00ffff;
            padding: 10px;
            margin-bottom: 20px;
            box-shadow: 9px 17px 48px rgba(0, 255, 255, 0.4);
            backdrop-filter: blur(19px);
        }

        /* Main countdown box */
        .countdown {
            z-index: 2;
            padding: 20px 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px rgba(0, 255, 255, 0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 255, 255, 0.2);
            max-width: 440px;
        }

        /* Typing animation text */
        /* .typing {
  font-size: 3em;
  font-weight: bold;
  color: #00ffff;
  min-height: 1.2em;
  margin-bottom: 20px;
  height: 64px;
} */

        /* Timer & Current Time */
        #timer,
        #current-time {
            font-size: 1.5em;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 5px 0;
        }

        /* Background stars */
        .stars {
            width: 100%;
            height: 100%;
            background: transparent;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            overflow: hidden;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #00ffcc;
            border-radius: 50%;
            animation: move 10s linear infinite;
            opacity: 0.8;
        }

        @keyframes move {
            0% {
                transform: translateY(0);
                opacity: 1;
            }

            100% {
                transform: translateY(100vh);
                opacity: 0;
            }
        }

        /* 📱 Mobile adjustments */
        @media (max-width: 600px) {
            .typing {
                font-size: 2em;
            }

            #timer,
            #current-time {
                font-size: 1.2em;
            }

            .countdown {
                padding: 15px 20px;
            }
        }

        /* 💻 Tablet adjustments */
        @media (min-width: 601px) and (max-width: 900px) {
            .typing {
                font-size: 2.5em;
            }

            #timer,
            #current-time {
                font-size: 1.3em;
            }
        }

        #starfield {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            background: radial-gradient(ellipse at center, #000 0%, #000 100%);
            display: block;
        }
    </style>
</head>

<body>
    <canvas id="starfield"></canvas>

    <!-- <div class="logo">
        <a href="#">
            <img src="logo.svg" alt="Logo">

        </a>
    </div> -->
    <div class="countdown">
        <div class="typing" style="height: 50px;" id="typing-text"></div>
        <div id="timer">Loading countdown...</div>
        <div class="clock-container">
            <h1>
                Now:-<span id="clock">00:00:00</span> <span id="ampm">AM</span>
            </h1>
        </div>
    </div>
</body>

</html>
<script>
    let text = "Coming Soon";
    let i = 0;
    let deleting = false;
    let typingText = document.getElementById("typing-text");

    function type() {
        if (!deleting) {
            typingText.textContent = text.substring(0, i + 1);
            i++;
            if (i === text.length) {
                deleting = true;
                setTimeout(type, 1000);
                return;
            }
        } else {
            typingText.textContent = text.substring(0, i - 1);
            i--;
            if (i === 0) {
                deleting = false;
            }
        }
        setTimeout(type, deleting ? 80 : 150);
    }
    type();

    // Countdown
    let launchDate = new Date("2026-01-01T00:00:00").getTime();
    let timer = document.getElementById("timer");

    function updateCountdown() {
        let now = new Date().getTime();
        let diff = launchDate - now;

        if (diff <= 0) {
            timer.innerHTML = "We're Live!";
            return;
        }

        let days = Math.floor(diff / (1000 * 60 * 60 * 24));
        let hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
        let minutes = Math.floor((diff / (1000 * 60)) % 60);
        let seconds = Math.floor((diff / 1000) % 60);

        timer.innerHTML = "Launch In: " + days + "D " + hours + "H " + minutes + "M " + seconds + "S";
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);


    function updateClock() {
        const clock = document.getElementById('clock');
        const ampm = document.getElementById('ampm');
        const now = new Date();

        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();

        // Determine AM/PM
        let period = hours >= 12 ? 'PM' : 'AM';

        // Convert to 12-hour format
        hours = hours % 12;
        hours = hours ? hours : 12; // if hour == 0, set to 12

        // Pad with leading zeros
        let h = hours.toString().padStart(2, '0');
        let m = minutes.toString().padStart(2, '0');
        let s = seconds.toString().padStart(2, '0');

        clock.textContent = `${h}:${m}:${s}`;
        ampm.textContent = period;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>