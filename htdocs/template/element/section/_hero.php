<?php
$current_section_id = $sec['id'];
$fields = dbSelect('fields', "section_id = '$current_section_id'", '*', 'id ASC');

$section_data = [];
foreach ($fields as $f) {
    $decoded = json_decode($f['field_value'], true);
    if ($f['field_type'] == 'textarea') {
        $section_data[$f['field_name']] = $decoded['content'] ?? '';
    } elseif ($f['field_type'] == 'gallery') {
        $section_data[$f['field_name']] = $decoded['images'] ?? [];
    }
}
if (!defined('IMG_PATH')) {
    define('IMG_PATH', 'admin/uploads/'); 
}

$banner_text = $section_data['home-banner'] ?? '';
$banner_imgs = $section_data['banner-img'] ?? [];
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="<?= !empty($banner_imgs) ? 'col-md-6' : 'col-md-12' ?>">
                <div class="hero-content-wrapper">
                    <?= $banner_text; ?>
                </div>
            </div>

            <?php if (!empty($banner_imgs)): ?>
                <div class="col-md-6">
                    <div class="swiper heroSwiper">
                        <div class="swiper-wrapper">
                            <?php foreach ($banner_imgs as $img): ?>
                                <div class="swiper-slide">
                                    <img src="<?= IMG_PATH ?><?= $img ?>" class="img-fluid rounded" alt="Banner Image">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".heroSwiper", {
        loop: true,
        autoplay: { delay: 3000 },
        pagination: { el: ".swiper-pagination", clickable: true },
    });
</script>