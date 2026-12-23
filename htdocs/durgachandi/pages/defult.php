<?php
$sections = json_decode($row['section'], true);
$page_title = $row['page_name'];

// include './frontend/header.php';
?>



        <?php
        // include './frontend/banner.php';

        if (!empty($sections) && is_array($sections)) {
            foreach ($sections as $sec_name) {
                $file_path = "pages/sections/" . $sec_name . ".php";
                if (file_exists($file_path)) {
                    include $file_path;
                } else {
                    echo "";
                }
            }
        } else {
            echo "<p>No section avilable</p>";
        }
        ?>
