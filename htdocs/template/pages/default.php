<main>
    <?php if (!empty($sections)): ?>
        <?php foreach ($sections as $sec): ?>
            <?php 
                $section_type = $sec['section_type'];
                $section_id = $sec['id'];
                $section_path = "template/element/section/" . $section_type . ".php";
                $field_sql = "SELECT * FROM fields WHERE section_id = '$section_id' ORDER BY id ASC";
                $field_res = mysqli_query($conn, $field_sql);
                $fields = [];
                while ($f = mysqli_fetch_assoc($field_res)) {
                    $fields[] = $f;
                }
                if (file_exists($section_path)) {
                    include $section_path;
                } else {
                    echo "<div class='container py-3'><div class='alert alert-danger'>File not found: $section_path</div></div>";
                }
            ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="container py-5 text-center">
            <div class="alert alert-warning">No sections added to this page yet.</div>
        </div>
    <?php endif; ?>
</main>