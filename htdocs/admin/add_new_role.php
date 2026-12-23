<?php
$PageTitle = 'Add New Role';
include 'includes/header.php';
$rows = dbSelect("admin", "id = 1", "all_permissions ,block_permission");
$checkedPermissions = [];
if (!empty($rows)) {
    $all_permissions = json_decode($rows[0]['all_permissions'], true);
    $block_permission = json_decode($rows[0]['block_permission'], true);
    $permissions = array_diff($all_permissions, $block_permission);
} else {

    $dir = 'C:\\xampp\\htdocs\\portfolio';
    $pages = [];

    // Scan all PHP files
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
        if (!$file->isDir() && strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION)) === 'php') {
            $pages[] = pathinfo($file->getFilename(), PATHINFO_FILENAME);
        }
    }
    // Remove duplicates
    $pages = array_unique($pages);
    // Convert to JSON
    $jsonData = json_encode($pages);
    // Prepare data to update
    $data = [
        'all_permissions' => $jsonData,
        // 'all_pages'       => $jsonData
    ];
    // Update using your dbUpdate function
    $updated = dbUpdate('admin', $data, "id = 1");
    if ($updated) {
        echo "All pages and permissions saved successfully!";
    } else {
        echo "No changes were made.";
    }
}

?>
<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i> Add New Role</h1>

<div class="card-body">
    <?= alertmessage(); ?>
    <form action="code.php" method="POST">
        <div class="row">
            <div class="col-6">
                <div class="card custom-card p-2 " id="tt">
                    <label class="form-label text-cyan">Add New Role</label>
                    <input type="text" name="new_user_role" class="form-control" placeholder="Enter New User Role" required>
                    <button type="submit" name="submitrole" class="btn btn-s btn-cyan mt-3">Submit</button>
                </div>
            </div>
            <div class="col-6 ">
                <div class="card custom-card p-2 ">
                    <div class="card-header mb-2 custom-card-header text-center ">Add Permission</div>
                    <table class="table  table-dark custom-card " id="userTable">
                        <thead class="position-relative">
                            <tr>
                                <th>
                                    <input class="form-check-input ms-0" type="checkbox" id="all">
                                    <label class="form-check-label" for="all">Select All</label>
                                </th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                $count = 0;
                                $tdperrow = 3;
                                $total = count($permissions);
                                foreach ($permissions as $perm) {
                                    $count++;
                                ?>
                                    <td>
                                        <input id="<?= htmlspecialchars($perm) ?>" class="ms-0 form-check-input perm-checkbox" type="checkbox" name="userpermission[]" value="<?= htmlspecialchars($perm) ?>">
                                        <label class="form-check-label" for="<?= htmlspecialchars($perm) ?>"> <?= htmlspecialchars(str_replace("_", " ", $perm)) ?> </label>
                                    </td>
                                <?php
                                    if ($count % $tdperrow == 0 && $count < $total) {
                                        echo '</tr><tr>';
                                    }
                                }
                                $remain = $count % $tdperrow;
                                if ($remain != 0) {
                                    $empty = $tdperrow - $remain;
                                    echo str_repeat('<td></td>', $empty);
                                }
                                ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
    <div class="card custom-card  mt-3 p-2 " id="dd">
        <form method="post" action="code.php">
            <div class="card-header mb-2 custom-card-header text-center ">Block Permission</div>
            <div class="row" style="display: none;">
                <?php
                if (!empty($all_permissions)) {
                    foreach ($all_permissions as $perm) {
                        $checked = in_array($perm, $block_permission) ? "checked" : "";
                ?>
                        <div class="col-4">
                            <div class="form-check mb-2">
                                <input id="<?= $perm . 'block' ?>" class="form-check-input perm-checkbox" type="checkbox" name="updatepermissions[]" value="<?= $perm ?>" <?= $checked ?>>
                                <label class="form-check-label" for="<?= $perm . 'block' ?>"> <?= ucwords(str_replace("_", " ", $perm)) ?> </label>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
                <span>
                    <input type="submit" value="Submit" name="block_permissionsr" class="btn btn-sm btn-cyan mt-3">
                </span>
            </div>

        </form>
    </div>
</div>


<?php include 'includes/footer.php'; ?>

<script>
    $("#dd").click(function() {
        $('#dd .row').slideToggle(200);
        $('html, body').animate({
            scrollTop: $(this).offset().top
        }, 500);
    });

    $('#dd .row').click(function(event) {
        event.stopPropagation();
    });
    $("#dd").insertAfter("#tt");
    $(document).ready(function() {
        $('#userTable').DataTable({
            "paging": true,
            "pageLength": 2,
            "lengthChange": false,
            "searching": false,
            "ordering": false,
            "info": false,
            "autoWidth": true
        });
    });
    $(document).ready(function() {
        // Toggle all checkboxes when "Select All" is clicked
        $(" #userTable #all").on("change", function() {
            $("#userTable .perm-checkbox").prop("checked", $(this).prop("checked"));
        });

        // Update "Select All" checkbox state based on individual checkboxes
        $(document).on("change", "#userTable .perm-checkbox", function() {
            $("#userTable #all").prop("checked", $(".perm-checkbox:checked").length === $(".perm-checkbox").length);
        });
    });
</script>