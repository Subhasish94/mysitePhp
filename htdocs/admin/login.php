<?php 
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashbord.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="../admin/assets/images/fav.png" />
    <link rel="shortcut icon" href="../admin/assets/images/fav.png" type="image/x-icon">
    <link href="../admin/assets/css/bootstrap.min.css?nocache=<?= time(); ?>" rel="stylesheet" />
    <title>Login</title>
    <style>
        *,
        body,
        html {
            margin: 0;
            padding: 0
        }

        .content,
        h2 {
            text-align: center
        }

        .box,
        .inputBox i,
        body,
        html {
            overflow: hidden
        }

        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
        }

        body,
        html {
            background-color: #0d0d0d;
            /* color: #fff; */
            font-family: Arial, sans-serif;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, .8), rgba(0, 0, 0, 0)) top, linear-gradient(to top, rgba(0, 0, 0, .8), rgba(0, 0, 0, 0)) bottom, linear-gradient(to right, rgba(0, 0, 0, .8), rgba(0, 0, 0, 0)) left, linear-gradient(to left, rgba(0, 0, 0, .8), rgba(0, 0, 0, 0)) right, repeating-linear-gradient(-45deg, #000 0 20px, #1f1f1f 0 40px);
            background-repeat: no-repeat, no-repeat, no-repeat, no-repeat, repeat;
            background-size: 100% 100px, 100% 100px, 10% 100%, 10% 100%, 24px 24px;
            background-position: top, bottom, left, right, left bottom
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0
        }

        .content {
            position: relative;
            z-index: 1;
            top: 50%;
            transform: translateY(-50%)
        }

        .js-count-particles {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #fff;
            font-size: 14px;
            z-index: 10
        }

        .box::after,
        .box::before {
            content: '';
            z-index: 1;
            top: -50%;
            left: -50%;
            width: 380px;
            height: 420px;
            transform-origin: bottom right;
            background: linear-gradient(0deg, transparent, #45f3ff, #45f3ff)
        }

        .box::after,
        .box::before,
        form {
            position: absolute
        }

        .box,
        form {
            border-radius: 8px
        }

        .box,
        .inputBox,
        .inputBox input {
            position: relative
        }

        .inputBox input,
        .inputBox span {
            font-size: 1em;
            letter-spacing: .05em
        }

        .links,
        body,
        form {
            display: flex
        }

        .links a:hover,
        .links a:nth-child(2),
        h2 {
            color: #45f3ff
        }

        .box {
            width: 380px;
            height: auto;
            min-height: 450px;
            background: #1c1c1c;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 15px 25px rgba(0, 0, 0, .394);
            padding: 2px;
        }

        .box::before {
            animation: 6s linear infinite animate
        }

        .box::after {
            animation: 6s linear -3s infinite animate
        }

        @keyframes animate {
            0% {
                transform: rotate(0)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        form {
            inset: 2px;
            background: #28292d;
            padding: 30px 40px;
            z-index: 2;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            font-weight: 500;
            letter-spacing: .1em;
            color: #45f3ff;
            margin-bottom: 10px;
        }

        .inputBox {
            width: 100%;
            margin-top: 25px
        }

        .inputBox input {
            width: 100%;
            padding: 20px 10px 10px;
            background: 0 0;
            outline: 0;
            box-shadow: none;
            border: none;
            color: #fff;
            transition: .5s;
            z-index: 10
        }

        .inputBox i,
        .inputBox span {
            position: absolute;
            left: 0;
            transition: .5s;
            pointer-events: none
        }

        .inputBox span {
            padding: 20px 0 10px;
            color: #8f8f8f
        }

        .inputBox input:focus~span,
        .inputBox input:valid~span {
            color: #45f3ff;
            transform: translateX(0) translateY(-34px);
            font-size: .75em
        }

        .inputBox i {
            bottom: 0;
            width: 100%;
            height: 2px;
            background: #45f3ff;
            border-radius: 4px;
            z-index: 9
        }

        .inputBox input:focus~i,
        .inputBox input:valid~i {
            height: 44px
        }

        .links {
            justify-content: space-between;
            width: 100%;
        }

        .links a {
            margin: 10px 0;
            font-size: .75em;
            color: #8f8f8f;
            text-decoration: none;
        }

        .links a:hover {
            color: #45f3ff;
        }

        .login {
            background-color: #2d2d2d;
            transition: .5s;
            color: #0cc;
            border: 1px solid #444;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }

        .login:hover {
            border-color: #45f3ff;
            background-color: #3d3d3d;
        }

        .text-danger {
            color: #ff6b6b !important;
            font-size: 14px;
        }

        .text-center {
            text-align: center !important;
        }

        .mt-2 {
            margin-top: 10px !important;
        }

        .d-block {
            display: block !important;
        }

        /* CAPTCHA Styling */
        .captcha-container {
            width: 100%;
            /* margin: 15px 0; */
        }

        #captcha {
            border-radius: 4px;
            cursor: pointer;
            height: 70px;
            width: 100% !important;
            border: 1px solid #444;
            background: #1a1a2e;
            display: block;
        }

        #captchaInput {
            padding: 10px 12px;
            border-radius: 4px;
            border: 1px solid #444;
            background: #1c1c1c;
            color: #fff;
            width: 100%;
            font-size: 14px;
            margin-top: 10px;
            outline: none;
        }

        #captchaInput:focus {
            border-color: #45f3ff;
        }

        .refresh-captcha {
            background: transparent;
            border: 1px solid #444;
            color: #0cc;
            padding: 6px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 8px;
            font-size: 13px;
            transition: .3s;
            float: right;
        }

        .refresh-captcha:hover {
            border-color: #45f3ff;
            background: #3d3d3d;
        }

        .captcha-hint {
            color: #8f8f8f;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
    </style>

</head>

<body>
    <section class="aboutus">
        <div id="particles-js"></div>
        <div class="body">

            <div class="box">
                <form action="code.php" method="POST" autocomplete="off" id="loginForm" class="py-0">
                    <!-- <h2>Sign in</h2> -->
                    
                    <div class="inputBox">
                        <input type="text" name="username" required="required" value="subhasish">
                        <span>Username</span>
                        <i></i>
                    </div>
                    
                    <div class="inputBox">
                        <input type="password" name="password" required="required" value="12345">
                        <span>Password</span>
                        <i></i>
                    </div>
                    
                    <div class="links">
                        <a href="#">Forgot Password ?</a>
                        <a href="#">Signup</a>
                    </div>

                    <!-- Custom CAPTCHA -->
                    <div class="captcha-container">
                        <small class="captcha-hint">Click on CAPTCHA image to refresh</small>
                        <canvas id="captcha" width="300" height="70"></canvas>
                        <div class="row g-1  ">
                            <div class="col-9">
                                <input type="text" id="captchaInput" placeholder="Enter CAPTCHA code" required>
                            </div>
                            <div class="col-3">

                                <button type="button" class="refresh-captcha" onclick="generateCaptcha()">⟳</button>
                            </div>
                        </div>
                        
                        <input type="hidden" id="captchaVerified" name="captcha_verified" value="0">
                    </div>

                    <input type="submit" class="login" value="Login" name="login" id="loginBtn">
                    
                    <small class="text-center mt-2 d-block text-danger">
                        <?php
                        if (!empty($_SESSION['login_error'])) {
                            echo htmlspecialchars($_SESSION['login_error']);
                            unset($_SESSION['login_error']);
                        }
                        if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
                            echo 'Your session has expired. Please login again.';
                        }
                        if (isset($_GET['captcha_error']) && $_GET['captcha_error'] == 1) {
                            echo 'Invalid CAPTCHA. Please try again.';
                        }
                        ?>
                    </small>
                </form>

            </div>
        </div>

    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        // Particles.js configuration
        particlesJS("particles-js", {
            particles: {
                number: {
                    value: 120,
                    density: {
                        enable: !0,
                        value_area: 800
                    }
                },
                color: {
                    value: "#45f3ff"
                },
                shape: {
                    type: "polygon",
                    polygon: {
                        nb_sides: 5
                    }
                },
                opacity: {
                    value: .5,
                    random: !0
                },
                size: {
                    value: 3,
                    random: !0
                },
                line_linked: {
                    enable: !0,
                    distance: 150,
                    color: "#45f3ff",
                    opacity: .5,
                    width: 1
                },
                move: {
                    enable: !0,
                    speed: 2,
                    direction: "none",
                    random: !1,
                    straight: !1,
                    out_mode: "out",
                    bounce: !1
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: !0,
                        mode: "grab"
                    },
                    onclick: {
                        enable: !0,
                        mode: "push"
                    },
                    resize: !0
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 1
                        }
                    },
                    bubble: {
                        distance: 400,
                        size: 40,
                        duration: 2,
                        opacity: 8,
                        speed: 3
                    },
                    repulse: {
                        distance: 200,
                        duration: .4
                    },
                    push: {
                        particles_nb: 4
                    },
                    remove: {
                        particles_nb: 2
                    }
                }
            },
            retina_detect: !0
        });

        // CAPTCHA Variables
        let captchaText = "";

        function randomColor() {
            return "#" + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
        }

        function generateCaptcha() {
            document.getElementById('captchaVerified').value = '0';
            document.getElementById('captchaInput').value = '';
            document.getElementById('loginBtn').disabled = true;

            const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
            captchaText = "";
            
            for (let i = 0; i < 4; i++) {
                captchaText += chars.charAt(Math.floor(Math.random() * chars.length));
            }

            const canvas = document.getElementById("captcha");
            const ctx = canvas.getContext("2d");

            canvas.width = 300;
            canvas.height = 70;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Background
            const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
            gradient.addColorStop(0, '#1a1a2e');
            gradient.addColorStop(1, '#16213e');
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Grid lines
            ctx.strokeStyle = 'rgba(69, 243, 255, 0.08)';
            ctx.lineWidth = 0.5;
            for (let i = 0; i < canvas.width; i += 20) {
                ctx.beginPath();
                ctx.moveTo(i, 0);
                ctx.lineTo(i, canvas.height);
                ctx.stroke();
            }
            for (let i = 0; i < canvas.height; i += 20) {
                ctx.beginPath();
                ctx.moveTo(0, i);
                ctx.lineTo(canvas.width, i);
                ctx.stroke();
            }

            // Noise lines
            for (let i = 0; i < 10; i++) {
                ctx.strokeStyle = randomColor();
                ctx.lineWidth = Math.random() * 2 + 1;
                ctx.globalAlpha = 0.3;
                ctx.beginPath();
                ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
                ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
                ctx.stroke();
            }

            // Characters
            ctx.globalAlpha = 1;
            ctx.textBaseline = "middle";

            for (let i = 0; i < captchaText.length; i++) {
                ctx.save();
                
                const x = 25 + i * 42;
                const y = 38 + (Math.random() - 0.5) * 10;
                
                ctx.translate(x, y);
                ctx.rotate((Math.random() - 0.5) * 0.8);
                
                const fontSize = 28 + Math.random() * 8;
                ctx.font = `bold ${fontSize}px Arial`;
                
                ctx.shadowColor = 'rgba(69, 243, 255, 0.5)';
                ctx.shadowBlur = 8;
                
                ctx.fillStyle = randomColor();
                ctx.fillText(captchaText[i], 0, 0);
                
                ctx.restore();
            }

            // Dots
            for (let i = 0; i < 200; i++) {
                ctx.fillStyle = randomColor();
                ctx.globalAlpha = 0.5;
                ctx.fillRect(Math.random() * canvas.width, Math.random() * canvas.height, 2, 2);
            }

            // Circles
            for (let i = 0; i < 20; i++) {
                ctx.strokeStyle = randomColor();
                ctx.globalAlpha = 0.2;
                ctx.beginPath();
                ctx.arc(Math.random() * canvas.width, Math.random() * canvas.height, Math.random() * 5 + 1, 0, Math.PI * 2);
                ctx.stroke();
            }

            // Border
            ctx.globalAlpha = 1;
            ctx.strokeStyle = '#45f3ff';
            ctx.lineWidth = 1;
            ctx.strokeRect(0, 0, canvas.width, canvas.height);

            document.getElementById('loginBtn').disabled = true;
        }

        // Check CAPTCHA on input change
        document.getElementById('captchaInput').addEventListener('input', function() {
            const value = this.value.trim();
            
            if (value === captchaText) {
                document.getElementById('captchaVerified').value = '1';
                document.getElementById('loginBtn').disabled = false;
            } else {
                document.getElementById('captchaVerified').value = '0';
                document.getElementById('loginBtn').disabled = true;
            }
        });

        // Form submission validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const value = document.getElementById('captchaInput').value.trim();
            
            if (value !== captchaText) {
                e.preventDefault();
                document.getElementById('captchaVerified').value = '0';
                document.getElementById('loginBtn').disabled = true;
                generateCaptcha();
                return false;
            }
        });

        // Generate initial CAPTCHA
        generateCaptcha();

        // Click on canvas to refresh
        document.getElementById('captcha').addEventListener('click', generateCaptcha);
    </script>

</body>

</html>