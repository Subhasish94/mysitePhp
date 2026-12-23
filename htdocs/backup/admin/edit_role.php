<?php
$PageTitle = 'Edit Role';
include 'includes/header.php';

// Get role ID from URL
$role_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($role_id <= 0) {
    redirect('role-list.php', 'danger', 'alert-danger', 'Invalid role ID!');
}

// Fetch role data
$sql = "SELECT * FROM userpermission WHERE id = $role_id";
$result = mysqli_query($conn, $sql);
$role = mysqli_fetch_assoc($result);

if (!$role) {
    redirect('role-list.php', 'danger', 'alert-danger', 'Role not found!');
}

// Decode permissions JSON
$role_permissions = json_decode($role['permission'], true) ?: []; ?>

<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i>Edit Role</h1>

<div class="card-body">
    <?= alertmessage(); ?>
    <form action="code.php" method="POST">
        <input type="hidden" name="role_id" value="<?= $role['id']; ?>">
        <div class="row">
            <div class="col-6">
                <div class="card custom-card p-2 h-100">
                    <label class="form-label text-cyan">Role Name</label>
                    <input type="text" name="role_name" class="form-control" value="<?= ucwords(str_replace("_", " ", htmlspecialchars($role['user_role']))); ?>" required>
                    <button type="submit" name="update_role" class="btn btn-s btn-cyan mt-3">Update Role</button>
                </div>
            </div>
            <div class="col-6">
                <div class="card custom-card p-2 h-100">
                    <div class="card-header mb-2 custom-card-header text-center">Permissions</div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="all" checked>
                        <label class="form-check-label" for="all">Select All</label>
                    </div>
                    <div class="row">
                        <?php
                        foreach ($role_permissions as $perm) {
                        ?>
                            <div class="col-6 show-ckd">
                                <div class="form-check mb-1">
                                    <input class="form-check-input perm-checkbox" type="checkbox" name="userpermission[]" value="<?= $perm; ?>" id="<?= $perm; ?>" checked>
                                    <label class="form-check-label" for="<?= $perm; ?>"><?= ucfirst($perm); ?></label>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <hr class="bg-cyan">
                    <span class="row" id="append_div"></span>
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

<script>
    $(document).ready(function() {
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