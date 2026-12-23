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
    $education_heading = $section_data['education_heading'] ?? '';
    $each_deg = dbSelect('fields', "field_name = 'each_deg'", '*');
    ?>
 <section class="education-section common-pattern">
     <div class="container">
         <div class="education-card position-relative">
             <div class="Characters">
                 <?= $education_heading ?>
             </div>
             <div class="education-item d-block">
                 <?php
                    foreach ($each_deg as $each) {
                    ?>
                     <div class="edu-left">
                         <?php
                            $data = json_decode($each['field_value'], true);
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
 <style>
     .education-item ul,
     .education-item ol {
         display: inline-block;
         width: 49%;
         vertical-align: top;
         /* margin-top: 20px; */
         padding-left: 20px;

     }

     .education-item ul .chip{
         list-style: none;
         color: #000;
     }

     .education-item li {
         margin: 10px 0;
     }
 </style>