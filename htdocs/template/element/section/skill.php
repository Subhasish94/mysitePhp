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

$skills_heading = $section_data['skills_heading'] ?? '';
$skills_long = $section_data['skills_long'] ?? '';
$skill_fields = dbSelect('fields', "field_name = 'each_skill'", '*');
?>
<!-- skill -->
<section class="skills bg-animation common-pattern">
    <div class="container">
        <div class="progress-wrap">
            <div class="Characters">
                <?= $skills_heading  ?>
            </div>
            <div class="MoreAboutSkill Lines">
                <?= $skills_long  ?>
            </div>
            <div class="progress-section">
                <div class="progress-grid">
                    <?php foreach ($skill_fields as $skill) { ?>
                        <div class="each-progrss-bar">
                            <?php
                            $data = json_decode($skill['field_value'], true);
                            echo $data['content'];
                            ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>