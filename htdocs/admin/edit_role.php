<?php
$PageTitle = 'Edit Role';
include 'includes/header.php';

// 1. Get and Validate ID
$role_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($role_id <= 0) {
    redirect('role-list.php', 'danger', 'alert-danger', 'Invalid role ID!');
}

// 2. Fetch Role Data
$sql = "SELECT * FROM userpermission WHERE id = $role_id LIMIT 1";
$result = mysqli_query($conn, $sql);
$role = mysqli_fetch_assoc($result);

if (!$role) {
    redirect('role-list.php', 'danger', 'alert-danger', 'Role not found!');
}

// 3. Decode permissions JSON
$role_permissions = json_decode($role['permission'], true) ?: [];
?>

<div class="container-fluid px-4">
    <h1 class="mt-4"><i class="fas fa-users-cog text-cyan me-2"></i>Edit Role</h1>
    <?= alertmessage(); ?>

    <form action="code.php" method="POST">
        <input type="hidden" name="role_id" value="<?= $role['id']; ?>">
        
        <div class="row">
            <div class="col-md-5">
                <div class="card custom-card p-3 shadow-sm">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-cyan">Role Name</label>
                        <input type="text" name="role_name" class="form-control" 
                               value="<?= ucwords(str_replace("_", " ", htmlspecialchars($role['user_role']))); ?>" required>
                    </div>
                    <button type="submit" name="update_role" class="btn btn-cyan w-100">
                        <i class="fas fa-save me-1"></i> Update Role & Permissions
                    </button>
                    <a href="role-list.php" class="btn btn-light w-100 mt-2">Cancel</a>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card custom-card p-3 shadow-sm">
                    <div class="card-header bg-transparent border-bottom mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Manage Permissions</span>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="all">
                                <label class="form-check-label" for="all">Select All</label>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="permission_container">
                        <?php foreach ($role_permissions as $perm): ?>
                            <div class="col-6 show-ckd mb-2">
                                <div class="form-check border p-2 rounded">
                                    <input class="form-check-input perm-checkbox ms-0" type="checkbox" 
                                           name="userpermission[]" value="<?= htmlspecialchars($perm); ?>" 
                                           id="<?= $perm; ?>" checked>
                                    <label class="form-check-label ms-2" for="<?= $perm; ?>">
                                        <?= ucfirst(str_replace("_", " ", $perm)); ?>
                                    </label>
                                    <span class="float-end text-danger remove_perm" style="cursor:pointer;">
                                        <i class='fas fa-times'></i>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="row" id="append_div"></div>

                    <hr class="bg-cyan">
                    
                    <div class="input-group mb-2">
                        <input type="text" class="form-control new_per" placeholder="Add custom permission (e.g. delete_records)">
                        <button type="button" class="btn btn-cyan" id="add_new">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Check "Select All" status on load
    checkSelectAll();

    // Toggle All Checkboxes
    $("#all").on("change", function() {
        $(".perm-checkbox").prop("checked", $(this).prop("checked"));
    });

    // Update "Select All" when individual checkboxes change
    $(document).on("change", ".perm-checkbox", function() {
        checkSelectAll();
    });

    function checkSelectAll() {
        let total = $(".perm-checkbox").length;
        let checked = $(".perm-checkbox:checked").length;
        $("#all").prop("checked", total > 0 && total === checked);
    }

    // Add new permission dynamically
    var i = 1;
    $("#add_new").click(function(e) {
        e.preventDefault();
        var raw_val = $(".new_per").val().trim();
        var formatted = raw_val.toLowerCase().replace(/\s+/g, "_");

        if (raw_val === "") {
            alert("Please enter a permission name");
            return;
        }

        var newField = `
            <div class="col-6 show-ckd mb-2">
                <div class="form-check border p-2 rounded border-cyan">
                    <input id="new_perm_${i}" class="form-check-input perm-checkbox ms-0" type="checkbox" 
                           name="userpermission[]" value="${formatted}" checked>
                    <label class="form-check-label ms-2" for="new_perm_${i}">${raw_val}</label>
                    <span class="float-end text-danger remove_perm" style="cursor:pointer;">
                        <i class='fas fa-times'></i>
                    </span>
                </div>
            </div>`;

        $("#append_div").append(newField);
        $(".new_per").val("");
        checkSelectAll();
        i++;
    });

    // Remove permissions
    $(document).on("click", ".remove_perm", function() {
        $(this).closest(".show-ckd").remove();
        checkSelectAll();
    });
});
</script>