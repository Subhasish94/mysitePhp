<?php
$PageTitle = 'Add User';
include 'includes/header.php';

// ================== Fetch Roles ==================
$selectRole = dbSelect('userpermission'); // fetch all roles

// Flatten permissions for display
$new_arr = [];
foreach ($selectRole as $role) {
    $permArray = json_decode($role['permission'], true);
    if (is_array($permArray)) {
        $new_arr = array_merge($new_arr, $permArray);
    }
}
$uniqueper = array_unique($new_arr);
?>

<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i> User & Role Management</h1>

<div class="card custom-card">
    <div class="card-header custom-card-header">
        <h4>User Details</h4>
    </div>
    <div class="card-body">
        <?= alertmessage(); ?>
        <form action="code.php" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-7">
                    <div class="card custom-card p-2 h-100">
                        <div class="mb-3">
                            <label class="form-label text-cyan">User Name</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter user name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-cyan">User Phone Number</label>
                            <input type="text" name="usermobile" class="form-control" placeholder="Enter user phone number">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-cyan">User Email Address</label>
                            <input type="text" name="useremail" class="form-control" placeholder="Enter user email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-cyan">User Password</label>
                            <input type="password" name="userpassword" class="form-control" placeholder="Enter password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-cyan">Select Role</label>
                            <select class="form-select" id="selectRole" name="userrole">
                                <option value="">-- Choose Role --</option>
                                <?php foreach ($selectRole as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= str_replace("_"," ",$role['user_role']) ?></option>
                                <?php endforeach; ?>
                                <option value="addnew">+ Add new role</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <label class="form-label text-cyan me-2">Is Block?</label>
                            <label class="switch">
                                <input type="checkbox" name="userblock">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-5">
                    <div class="card custom-card h-100">
                        <div class="card-header custom-card-header text-center">Upload Photo</div>
                        <div class="card-body">
                            <div class="add-image-box position-relative d-block m-auto" style="height:150px;width:150px;">
                                <img id="preview" src="assets/images/users/default.jpg" alt="Image Preview" class="p-2 m-auto" style="height:150px;width:150px;">
                                <input type="file" name="userphoto" id="userphoto" class="position-absolute h-100 w-100 top-0 start-0 opacity-0" style="cursor:pointer;">
                            </div>
                            <hr class="text-cyan">
                            <div class="card-header mb-2 custom-card-header text-center pt-0">User Permissions</div>
                            <ol id="permissionsList" class="row">
                                <?php if(count($uniqueper) > 0): ?>
                                    <?php foreach($uniqueper as $perm): ?>
                                        <li class="col-6 p-0"><?= htmlspecialchars($perm) ?></li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class='col-12 text-center text-danger list-unstyled pe-5'>No Permission Found</li>
                                <?php endif; ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-4 border-top pt-3">
                <button type="submit" name="save_user" class="btn btn-cyan me-2"><i class="fas fa-save me-2"></i> Save</button>
                <a href="user-list.php" class="btn btn-outline-danger"><i class="fas fa-arrow-left me-2"></i> User List</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // Show preview when image is selected
    $("#userphoto").on('change', function(e) {
        const [file] = this.files;
        if(file) {
            $("#preview").attr("src", URL.createObjectURL(file)).show();
        }
    });

    // Load permissions dynamically via AJAX
    $("#selectRole").on('change', function() {
        const roleId = $(this).val();
        if(roleId === "") {
            alert("Choose a valid role");
        } else if(roleId === "addnew") {
            window.location.href = "add_new_role.php";
        } else {
            $.ajax({
                url: 'ajax_handler.php',
                type: 'POST',
                data: { role_id: roleId },
                dataType: 'html',
                success: function(response) {
                    $('#permissionsList').html(response);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    $('#permissionsList').html("<p class='text-danger'>Failed to load permissions.</p>");
                }
            });
        }
    });
</script>
