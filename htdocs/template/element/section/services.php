<?php
$current_section_id = $sec['id'];
$fields = dbSelect('fields', "section_id = '$current_section_id'", '*');
$section_data = [];
foreach ($fields as $f) {
    $decoded = json_decode($f['field_value'], true);
    if ($f['field_type'] == 'textarea') {
        $section_data[$f['field_name']] = $decoded['content'] ?? '';
    }
}
$serviceRows = dbSelect('fields', "section_id = '$current_section_id' AND field_name = 'services'", '*');
$services = [];
foreach ($serviceRows as $row) {
    $decoded = json_decode($row['field_value'], true);
    $services[] = $decoded['content'] ?? '';
}
$services = array_slice($services, 0, 4);
?>



<section id="services" class="services common-pattern">
    <div class="container">
        <h2 class="section-title">My Services</h2>
        <div class="service-cards">
            <div class="service-card">
                <i class="icon fas fa-laptop-code"></i>
                <?= $services[0]; ?>
            </div>
            <div class="service-card">
                <i class="icon fas fa-mobile-alt"></i>
                <?= $services[1]; ?>
            </div>
            <div class="service-card">
                <i class="icon fas fa-paint-brush"></i>
                <?= $services[2]; ?>
            </div>
            <div class="service-card">
                <i class="icon fas fa-code"></i>
                <?= $services[3]; ?>
            </div>
        </div>
    </div>
</section>