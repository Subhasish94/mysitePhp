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

$home_abt_short = $section_data['home_abt_short'] ?? '';
$home_long = $section_data['home_long'] ?? '';
$banner_imgs = $section_data['banner-img'] ?? [];
$button = $section_data['btnID'] ?? null;
?>
<!-- !-- Fancybox CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />

<!-- Fancybox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

<section class="projectssec common-pattern">
    <div class="container">
        <div class="projectssecHeading Characters">
            <h2>Portfolio</h2>
        </div>
        <!-- Filter Controls -->
        <div class="filter-controls">
            <div class="filter-buttons">
                <button class="filter-btn" data-tech="all">All</button>
                <button class="filter-btn" data-tech="HTML">HTML,Css</button>
                <button class="filter-btn" data-tech="JavaScript">JavaScript</button>
                <button class="filter-btn" data-tech="React">React</button>
                <button class="filter-btn" data-tech="Node.js">Node.js</button>
            </div>

        </div>
        <div class="projects">

            <div class="card" data-tech="HTML CSS">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/9QNv3QHB/Photo1.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>Portfolio Website</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>HTML</li>
                            <li>CSS <a href="https://i.postimg.cc/9QNv3QHB/Photo1.jpg" data-fancybox="gallery">show</a></li>
                        </ul>
                    </div>

                    
                </div>
            </div>
            <div class="card" data-tech="JavaScript HTML CSS">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/MTZRyqXh/Photo2.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>To-Do App</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>JavaScript</li>
                            <li>HTML</li>
                            <li>CSS</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card" data-tech="React Node.js">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/nrgDbmTJ/Photo3.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>Chat Application</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>React</li>
                            <li>Node.js</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card" data-tech="HTML CSS JavaScript">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/YqTV2qS2/Photo4.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>Landing Page</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>HTML</li>
                            <li>CSS</li>
                            <li>JavaScript</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card" data-tech="React">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/pTVccmsC/Photo5.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>Gallery App</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>React</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card" data-tech="Node.js">
                <div class="box">
                    <div class="imgBx">
                        <img src="https://i.postimg.cc/BbkhvM47/Photo6.jpg">
                    </div>
                    <div class="contentBx">
                        <div>
                            <h2>API Backend</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
                        </div>
                        <ul>
                            <li>Node.js</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="pagination">
            <button id="prevBtn">Prev</button>
            <span id="pageInfo"></span>
            <button id="nextBtn">Next</button>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        $('[data-fancybox]').fancybox({
            buttons: [
                "zoom",
                "slideShow",
                "thumbs",
                "close"
            ],
            animationEffect: "zoom",
            transitionEffect: "slide",
            loop: true
        });
    });
</script>