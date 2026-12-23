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

<section class="contact common-pattern">
    <div class="container">
        <div class="row align-items-center flex-row-reverse">
            <div class="col-lg-5">
                <div class="right-info">
                    <div class="contact-info">
                        <h3><i class="fas fa-address-card"></i> Contact Information</h3>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM website_info ORDER BY id DESC LIMIT 1");
                        $website = mysqli_fetch_assoc($result);
                        $pofileresult = mysqli_query($conn, "SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
                        $profile = mysqli_fetch_assoc($pofileresult);

                        ?>
                        <ul>
                            <li>
                                <i class="fas fa-globe"></i> <a href="https://subhasishkarmakar.page.gd/" target="_blank"> subhasishkarmakar.page.gd </a>
                            </li>

                            <?= (!empty($profile['contact_number']) || !empty($profile['contact_number_more']))
                                ? '<li><i class="fas fa-phone"></i>'
                                . (!empty($profile['contact_number'])
                                    ? ' <a href="tel:' . htmlspecialchars($profile['contact_number']) . '">' . htmlspecialchars($profile['contact_number']) . '</a>'
                                    : '')
                                . (!empty($profile['contact_number_more'])
                                    ? ' / <a href="tel:' . htmlspecialchars($profile['contact_number_more']) . '">' . htmlspecialchars($profile['contact_number_more']) . '</a>'
                                    : '')
                                . '</li>'
                                : ''
                            ?>

                            <?= (!empty($profile['contact_number']) || !empty($profile['contact_number_more']))
                                ? '<li><i class="fab fa-whatsapp"></i>'
                                . (!empty($profile['contact_number'])
                                    ? ' <a href="https://wa.me/' . htmlspecialchars($profile['contact_number']) . '" target="_blank">+91 ' . htmlspecialchars($profile['contact_number']) . '</a>'
                                    : '')
                                . (!empty($profile['contact_number_more'])
                                    ? ' / <a href="https://wa.me/' . htmlspecialchars($profile['contact_number_more']) . '" target="_blank">' . htmlspecialchars($profile['contact_number_more']) . '</a>'
                                    : '')
                                . '</li>'
                                : ''
                            ?>

                            <?= !empty($profile['ms_team'])
                                ? '<li><i class="fab fa-microsoft"></i> <a href="' . htmlspecialchars($profile['ms_team']) . '" target="_blank">Microsoft Teams</a></li>'
                                : ''
                            ?>

                            <?= !empty($profile['discord'])
                                ? '<li><i class="fab fa-discord"></i> <a href="' . htmlspecialchars($profile['discord']) . '" target="_blank">Discord</a></li>'
                                : ''
                            ?>

                            <?= !empty($website['address'])
                                ? '<li><i class="fas fa-city"></i> <span>' . htmlspecialchars($website['address']) . '</span></li>'
                                : ''
                            ?>

                            <?= !empty($website['email'])
                                ? '<li><i class="fas fa-envelope"></i> <a href="mailto:' . htmlspecialchars($website['email']) . '">' . htmlspecialchars($website['email']) . '</a></li>'
                                : ''
                            ?>

                            <?= !empty($profile['linkedIn'])
                                ? '<li><i class="fab fa-linkedin"></i> <a href="' . htmlspecialchars($profile['linkedIn']) . '" target="_blank">LinkedIn</a></li>'
                                : ''
                            ?>
                        </ul>
                    </div>
                </div>
            </div>			
            <div class="col-lg-7">
                <div class="contactbox">
                    <div class="contactbox-wrap">
                        <div class="contact-heading">
                            <h2>Leave us your info</h2>
                        </div>
                        <div class="form-group">
                            <input type="text" name="name" placeholder=" ">
                            <label>Your Full Name ( Required)</label>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder=" ">
                            <label>Your Email ( Required)</label>
                        </div>
                        <div class="form-group">
                            <input type="text" name="email" placeholder=" ">
                            <label>Subject</label>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder=" "></textarea>
                            <label>Your Message</label>
                        </div>
                        <button class="ripple-btn btn-cyan"><span class="text">Send Message</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>