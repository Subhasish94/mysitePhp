<?php
$result = mysqli_query($conn, "SELECT * FROM website_info ORDER BY id DESC LIMIT 1");
$website = mysqli_fetch_assoc($result);
$pofileresult = mysqli_query($conn, "SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
$profile = mysqli_fetch_assoc($pofileresult);
?>
<footer class="bg-animation">
    <div class="footer-container  container">
        <div class="footer-about">
            <div class="foorerlogo">
                <a href="/"> <img src="<?= BASE_URL . 'admin/assets/images/users/' . htmlspecialchars($website['logo'] ?? '') ?>" alt="Logo" class="mw-100"> </a>
            </div>
            <h3>subhsish</h3>
            <p>Frontend Developer | HTML/CSS | React</p>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <?php
                $main_menus = dbSelect('menus', "status = 1 AND parent_id = 0", "*", "id ASC");
                if (!empty($main_menus)) {
                    foreach ($main_menus as $menu) {
                        $route_query = dbSelect('routes', "page_id = " . $menu['page_id'], "url_path", "", "1");
                        $url_path = !empty($route_query) ? ltrim($route_query[0]['url_path'], '/') : "#";
                        $final_url = ($url_path == "#" || $url_path == "/") ? BASE_URL : BASE_URL . $url_path;
                        echo '<li><a href="' . htmlspecialchars($final_url) . '">' . strtoupper(htmlspecialchars($menu['title'])) . '</a></li>';
                    }
                }
                ?>
            </ul>
        </div>
        <div class="footer-social">
            <h4>Follow Me</h4>
            <div class="social-icons">
                <?= !empty($profile['gitHub']) ? '<a href="' . htmlspecialchars($profile['gitHub']) . '" target="_blank">GitHub</a>' : ''; ?>
                <?= !empty($profile['linkedIn']) ? '<a href="' . htmlspecialchars($profile['linkedIn']) . '" target="_blank">LinkedIn</a>' : ''; ?>
                <?= !empty($profile['twitter']) ? '<a href="' . htmlspecialchars($profile['twitter']) . '" target="_blank">Twitter</a>' : ''; ?>
                <?= !empty($profile['instagram']) ? '<a href="' . htmlspecialchars($profile['instagram']) . '" target="_blank">Instagram</a>' : ''; ?>
                <?= !empty($profile['facebook']) ? '<a href="' . htmlspecialchars($profile['facebook']) . '" target="_blank">Facebook</a>' : ''; ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Your subhsish. All Rights Reserved.</p>
    </div>
</footer>

<script src="<?= BASE_URL ?>template/element/js/bootstrap.bundle.min.js?nocache=<?= time() ?>"></script>
<script src="<?= BASE_URL ?>template/element/js/gsap.min.js?nocache=<?= time() ?>"></script>
<script src="<?= BASE_URL ?>template/element/js/particles.min.js?nocache=<?= time() ?>"></script>
<script src="<?= BASE_URL ?>template/element/js/ScrollTrigger.min.js?nocache=<?= time() ?>"></script>
<script type="module" src="<?= BASE_URL ?>template/element/js/main.js?nocache=<?= time() ?>"></script>
<script>
    particlesJS("particles-js", {
        "particles": {
            "number": {
                "value": 120,
                "density": {
                    "enable": true,
                    "value_area": 600
                }
            },
            "color": {
                "value": "#00ffff"
            },
            "shape": {
                "type": "polygon",
                "polygon": {
                    "nb_sides": 5
                }
            },
            "opacity": {
                "value": 0.5,
                "random": true
            },
            "size": {
                "value": 3,
                "random": true
            },
            "line_linked": {
                "enable": true,
                "distance": 100,
                "color": "#00ffff",
                "opacity": 0.4,
                "width": 1
            },
            "move": {
                "enable": true,
                "speed": 2,
                "direction": "none",
                "random": false,
                "straight": false,
                "out_mode": "out",
                "bounce": false
            }
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {
                "onhover": {
                    "enable": true,
                    "mode": "grab"
                },
                "onclick": {
                    "enable": true,
                    "mode": "push"
                },
                "resize": true
            },
            "modes": {
                "grab": {
                    "distance": 150,
                    "line_linked": {
                        "opacity": 1
                    }
                },
                "bubble": {
                    "distance": 200,
                    "size": 50,
                    "duration": 2,
                    "opacity": 8,
                    "speed": 3
                },
                "repulse": {
                    "distance": 200,
                    "duration": 0.4
                },
                "push": {
                    "particles_nb": 4
                },
                "remove": {
                    "particles_nb": 2
                }
            }
        },
        "retina_detect": true
    });
</script>
</body>

</html>