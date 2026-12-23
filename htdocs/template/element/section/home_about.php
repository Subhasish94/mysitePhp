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

$result = mysqli_query($conn, "SELECT * FROM website_info ORDER BY id DESC LIMIT 1");
$website = mysqli_fetch_assoc($result);
$pofileresult = mysqli_query($conn, "SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
$profile = mysqli_fetch_assoc($pofileresult)
?>
<!-- aboutus -->
<section class="aboutus">
    <div id="particles-js"></div>
    <div class="content ">
        <div class="Characters">
            <?= $home_abt_short ?>
        </div>
        <div class="Lines">
            <?= $home_long ?>
        </div>
        <div class="row text-start lines about_info">
            <div class="col-lg-6">
                <ul>
                    <!-- <li><strong>Birthday:</strong> <span>15 September 1995</span></li> -->
                    <li><strong>Website:</strong> <a href="https://subhasishkarmakar.page.gd/">subhasishkarmakar.page.gd</a></li>
                    <?= (!empty($profile['contact_number']) || !empty($profile['contact_number_more']))
                        ? '<li><strong>Phone:</strong>'
                        . (!empty($profile['contact_number'])
                            ? '<span> <a href="tel:' . htmlspecialchars($profile['contact_number']) . '">' . htmlspecialchars($profile['contact_number']) . '</a></span>'
                            : '')
                        . (!empty($profile['contact_number_more'])
                            ? ' / <a href="tel:' . htmlspecialchars($profile['contact_number_more']) . '">' . htmlspecialchars($profile['contact_number_more']) . '</a>'
                            : '')
                        . '</li>'
                        : ''
                    ?>
                    <?= !empty($website['address']) ? '<li><strong>City:</strong> <span>' . htmlspecialchars($website['address']) . '</span></li>' : '' ?>
                </ul>
            </div>
            <div class="col-lg-6">
                <ul>
                    <li><strong>Degree:</strong> <span>Bachelor</span></li>
                    <?= !empty($website['email']) ? '<li><strong>Email:</strong> <a href="mailto:' . htmlspecialchars($website['email']) . '">' . htmlspecialchars($website['email']) . '</a></li>' : '' ?>
                    <li><strong>Freelance:</strong> <span>Not Available</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container d-none">
        <div class="row gy-4">
            <div class="col-lg-3 col-md-6">
                <div class="stats-item">
                    <span class="count">232</span>
                    <p><strong>Happy Clients</strong>
                        <!-- <span>cognation</span> -->
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-item">
                    <span class="count">521</span>
                    <p><strong>Projects</strong></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-item">
                    <span class="count">1453</span>
                    <p><strong>Hours Of Support</strong> </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stats-item">
                    <span class="count">32</span>
                    <p><strong>Hard Workers</strong> </p>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .about_info a {
        color: #00ffff;
    }
</style>