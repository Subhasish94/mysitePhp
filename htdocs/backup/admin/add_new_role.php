<?php

$PageTitle = 'Add New Role';
include 'includes/header.php';
$rows = dbSelect("admin", "id = 1", "all_permissions,all_pages");
$checkedPermissions = [];
$btnclick = isset($_POST['block_permissionsr']) && !empty($_POST['permissions']);

if (!empty($rows)) {
    if ($btnclick) {
        $checkedPermissions = $_POST['permissions'];
        $jsonChecked = json_encode($checkedPermissions);
        echo $jsonChecked;
        // Update checked permissions in the database   

    }
    // Decode JSON into PHP array
    $allpermissions = json_decode($rows[0]['all_permissions'], true);
    $pages = json_decode($rows[0]['all_pages'], true);
    $permissions = array_diff($allpermissions, $checkedPermissions);


    echo "<pre>";
    // print_r($permissions);
    echo "</pre>";
} else {
    echo "No data found.";
}






// exit;

?>




<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i> Add New Role</h1>

<div class="card-body">
    <?= alertmessage(); ?>
    <div class="card custom-card p-2 ">
        <form method="post">
            <input type="submit" value="show all table" name="show" class="btn btn-sm btn-cyan mt-3">

            <div class="mt-4">
                <?php
                if (isset($_POST['show'])) {
                ?>
                    <div class="card-header mb-2 custom-card-header text-center ">block Permission</div>
                    <div class="row">
                        <?php
                        if (!empty($permissions)) {
                            foreach ($permissions as $perm) {
                        ?>
                                <div class="col-4">
                                    <div class="form-check mb-2">
                                        <input id="<?= $perm ?>" class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" value="<?= $perm ?>">
                                        <label class="form-check-label" for="<?= $perm ?>"><?= str_replace("_", " ", $perm) ?></label>
                                    </div>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                    <input type="submit" value="Submit" name="block_permissionsr" class="btn btn-sm btn-cyan mt-3">
                <?php
                }
                ?>
            </div>
        </form>
    </div>
    <form action="code.php" method="POST">
        <div class="row">
            <div class="col-6">
                <div class="card custom-card p-2 ">
                    <label class="form-label text-cyan">Add New Role</label>
                    <input type="text" name="new_user_role" class="form-control" placeholder="Enter New User Role" required>
                    <button type="submit" name="submitrole" class="btn btn-s btn-cyan mt-3">Submit</button>
                </div>
            </div>
            <div class="col-6 ">
                <div class="custom-card">
                    <table class="table  table-dark custom-card " id="userTable">
                        <thead class="position-relative">
                            <tr>
                                <th>
                                    <input class="form-check-input ms-0" type="checkbox" id="all">
                                    <label class="form-check-label" for="all">Select All</label>
                                </th>
                                <th></th>
                                <th></th>
                                <!-- <th></th> -->
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <?php
                                $count = 0;
                                $tdperrow = 3;

                                foreach ($permissions as $perm) {
                                ?>
                                    <td>
                                        <input id="<?= htmlspecialchars($perm) ?>" class=" ms-0 form-check-input perm-checkbox" type="checkbox"
                                            name="userpermission[]" value="<?= htmlspecialchars($perm) ?>">
                                        <label class="form-check-label" for="<?= $perm ?>"><?= str_replace("_", " ", $perm) ?></label>
                                    </td>
                                <?php

                                    $count++;
                                    if ($count % $tdperrow == 0) {
                                        echo '</tr><tr>';
                                    }
                                }

                                // last row fill (empty td)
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

                <div class="card custom-card p-2 h-100 d-none">
                    <div class="card-header mb-2 custom-card-header text-center ">Add Permission</div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="all">
                        <label class="form-check-label" for="all">Select All</label>
                        <div class="row">
                            <?php
                            if (!empty($permissions)) {
                                foreach ($permissions as $perm) {
                            ?>
                                    <div class="col-4">
                                        <div class="form-check mb-2">
                                            <input id="<?= $perm ?>" class="form-check-input perm-checkbox" type="checkbox" name="userpermission[]" value="<?= $perm ?>">
                                            <label class="form-check-label" for="<?= $perm ?>"><?= str_replace("_", " ", $perm) ?></label>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <hr class="bg-cyan">
                        <span class="row" id="append_div"></span>
                    </div>
                    <div class="my-3 ">
                        <div class="d-flex">
                            <input type="text" name="" class="form-control form-control-sm new_per" placeholder="Enter Permission">
                        </div>
                    </div>
                    <button class="btn btn-sm btn-cyan mt-2" id="add_new"><i class="fas fa-user-plus me-1"></i> Add New Permission</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
<style>
    #userTable tbody tr .form-check-input[type=checkbox]:checked {
        background: #333;
        z-index: 0;
    }

    #userTable tbody tr label {
        position: relative;
        z-index: 1;
    }

    #userTable tbody tr .form-check-input[type=checkbox] {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        margin: 0;
        top: 0;
        left: 0;
        border-radius: 0;
        border: 0;
        cursor: pointer;
    }

    #userTable tbody tr td {
        position: relative;
    }

    #userTable tbody tr td:hover {
        background-color: #333 !important;
        cursor: pointer;
    }

    #userTable tbody tr td {
        border: 1px solid #444 !important;
    }
</style>
<script>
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
        $("#all").on("change", function() {
            $(".perm-checkbox").prop("checked", $(this).prop("checked"));
        });

        // Update "Select All" checkbox state based on individual checkboxes
        $(document).on("change", ".perm-checkbox", function() {
            $("#all").prop("checked", $(".perm-checkbox:checked").length === $(".perm-checkbox").length);
        });

        // Add new permission dynamically
        var i = 1;
        $("#add_new").click(function(e) {
            e.preventDefault();

            var new_per = $(".new_per").val().trim();
            var formatted = new_per.replace(/\s+/g, "_"); // Replace spaces with underscores

            if (new_per === "") {
                alert("Please enter a permission");
                return;
            }

            // Create a new permission field
            var newField =
                `<div class="col-6 show-ckd">
                    <div class="form-check ">
                        <input id="show-ckd_${i}" class="form-check-input perm-checkbox" type="checkbox" name="userpermission[]" value="${formatted}">
                        <label class="form-check-label" for="show-ckd_${i}">${new_per}</label>
                        <span class="float-end text-danger remove_perm" style="cursor:pointer;">
                            <i class='fas fa-close'></i>
                        </span>
                    </div>
                </div>`;

            $("#append_div").append(newField);

            // Clear input
            $(".new_per").val("");
            i++;
            console.log(formatted);
        });

        // Remove dynamically added permissions
        $(document).on("click", ".remove_perm", function() {
            $(this).closest(".show-ckd").remove();
        });
    });
</script>