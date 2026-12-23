<?php
$current_section_id = $sec['id'];
$fields = dbSelect('fields', "section_id = '$current_section_id'", '*');

$section_data = [];
foreach ($fields as $f) {
    $decoded = json_decode($f['field_value'], true);
    if ($f['field_type'] == 'textarea') {
        $section_data[$f['field_name']] = $decoded['content'] ?? '';
    } elseif ($f['field_type'] == 'gallery') {
        $section_data[$f['field_name']] = $decoded['images'] ?? [];
    } elseif ($f['field_type'] === 'button') {
        $section_data[$f['field_name']] = [
            'text' => $decoded['text'] ?? '',
            'link' => $decoded['link'] ?? '#'
        ];
    }
}
if (!defined('IMG_PATH')) {
    define('IMG_PATH', 'admin/uploads/');
}

$banner_text = $section_data['home-banner'] ?? '';
$banner_imgs = $section_data['banner-img'] ?? [];
$button = $section_data['btnID'] ?? null;
?>

<section class="overflow-hidden">
    <div id="hero">
        <div class="container">
            <div class="hero-content-wrapper">
                <?= $banner_text; ?>
                <span id="text"></span>
                <?php
                if (!empty($button) && !empty($button['text'])) {
                ?>
                    <a href="template/element/images/<?= htmlspecialchars($button['link']) ?>" target="_blank" class="ripple-btn btn-black"> <span class="text"><?= htmlspecialchars($button['text']) ?> </span></a>
                <?php
                }
                ?>
            </div>
        </div>
        <div class="bannerImg">
            <?php
            foreach ($banner_imgs as $img) {
            ?>
                <div class="each-img">
                    <img src="<?= IMG_PATH . $img ?>" class=" rounded w-100" alt="Banner Image">
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({
        alpha: true
    });

    renderer.setSize(window.innerWidth, window.innerHeight);
    document.getElementById('hero').appendChild(renderer.domElement);

    camera.position.z = 5;

    // Particles
    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 2000;

    const posArray = new Float32Array(particlesCount * 3);

    for (let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 10;
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    const particlesMaterial = new THREE.PointsMaterial({
        size: 0.02,
        color: 0x00f5ff
    });

    const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particlesMesh);

    // Mouse movement
    let mouseX = 0;
    let mouseY = 0;

    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX / window.innerWidth - 0.5);
        mouseY = (event.clientY / window.innerHeight - 0.5);
    });

    function animate() {
        requestAnimationFrame(animate);

        particlesMesh.rotation.y += 0.001;
        particlesMesh.rotation.x += 0.001;

        camera.position.x += (mouseX * 2 - camera.position.x) * 0.05;
        camera.position.y += (-mouseY * 2 - camera.position.y) * 0.05;
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
    }

    animate();

    // Resize
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
</script>



<script>
    $(document).ready(function() {
        $('#hero h1').append($('#text'));
        const words = $('h1 ul li').map(function() {
            return $(this).text().trim();
        }).get();
        const colors = ['#00ffff', '#4d4dff', '#4dff4d', '#ffb84d', '#ff4dff'];

        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingSpeed = 100;
        const pause = 1500;

        function typeEffect() {
            const currentWord = words[wordIndex];

            if (!isDeleting) {
                $('#text').text(currentWord.substring(0, charIndex++));
                if (charIndex > currentWord.length) {
                    // Word completed, change color
                    $('#text').css('color', colors[wordIndex % colors.length]);
                    setTimeout(() => isDeleting = true, pause);
                }
            } else {
                $('#text').text(currentWord.substring(0, charIndex--));
                if (charIndex < 0) {
                    isDeleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                }
            }

            setTimeout(typeEffect, isDeleting ? typingSpeed / 2 : typingSpeed);
        }

        typeEffect();
    });
</script>