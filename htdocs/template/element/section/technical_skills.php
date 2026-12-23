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
    $technical_skills_heading = $section_data['technical_skills_heading'] ?? '';
    $technical_skill_fields = dbSelect('fields', "field_name = 'each_technical_skills'", '*');
    ?>

 <section class="technicalSkills common-pattern">
     <div class="container">
         <div class="skills-btm ">
             <div class="section-heading Characters">
                 <?= $technical_skills_heading ?>
             </div>
             <div class="row">
                 <?php
                    foreach ($technical_skill_fields as $techskill) {
                    ?>
                     <div class="col-lg-6">
                         <?php
                            $data = json_decode($techskill['field_value'], true);
                            echo $data['content'];
                            ?>
                     </div>
                 <?php
                    }
                    ?>
             </div>
         </div>
     </div>
 </section>