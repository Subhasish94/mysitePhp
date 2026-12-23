<?php session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="../admin/assets/images/fav.png" />
    <link rel="shortcut icon" href="../admin/assets/images/fav.png" type="image/x-icon">
    <link href="../admin/assets/css/bootstrap.min.css?nocache<?= time(); ?>" rel="stylesheet" />
    <title>login</title>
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
            color: #fff;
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
            height: 450px;
            background: #1c1c1c;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 15px 25px rgba(0, 0, 0, .394)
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
            padding: 50px 40px;
            z-index: 2;
            flex-direction: column
        }

        h2 {
            font-weight: 500;
            letter-spacing: .1em
        }

        .inputBox {
            width: 300px;
            margin-top: 35px
        }

        .inputBox input {
            width: 100%;
            padding: 20px 10px 10px;
            background: 0 0;
            outline: 0;
            box-shadow: none;
            border: none;
            color: #23242a;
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
            justify-content: space-between
        }

        .links a {
            margin: 10px 0;
            font-size: .75em;
            color: #8f8f8f;
            text-decoration: beige
        }

        .login {
            background-color: #2d2d2d;
            transition: .5s;
            color: #0cc;
            border-color: var(--dark-border)
        }

        .login:hover {
            border-color: #45f3ff;
        }
    </style>

</head>

<body>
    <section class="aboutus">
        <div id="particles-js"></div>
        <div class="body">

            <div class="box">
                <form action="code.php" method="POST" autocomplete="off">
                    <h2>Sign in</h2>

                    <div class="inputBox">
                        <input type="text" name="username" required="required" value="subhasish">
                        <span>Userame</span>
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
                    <input type="submit" class=" btn login" value="Login" name="login">
                    <small class="text-center mt-2 d-block text-danger">
                        <?php
                        if (!empty($_SESSION['login_error'])) {
                            echo $_SESSION['login_error'];
                            unset($_SESSION['login_error']);
                        }
                        if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
                            echo 'Your session has expired. Please login again.';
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
        var count_particles, stats, update;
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
        }), (stats = new Stats).setMode(0), stats.domElement.style.position = "absolute", stats.domElement.style.left = "0px", stats.domElement.style.top = "0px", document.body.appendChild(stats.domElement), count_particles = document.querySelector(".js-count-particles"), update = function() {
            stats.begin(), stats.end(), window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array && (count_particles.innerText = window.pJSDom[0].pJS.particles.array.length), requestAnimationFrame(update)
        }, requestAnimationFrame(update);
    </script>

</body>

</html>