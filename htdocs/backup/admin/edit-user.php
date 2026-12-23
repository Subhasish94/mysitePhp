<?php
$PageTitle = 'Edit User';
include 'includes/header.php';

// --------------- Get User ID ----------------
$id_to_find = (int)($_GET['id'] ?? 0);
if ($id_to_find <= 0) {
    redirect('user-list.php', 'danger', 'alert-danger', 'Invalid User ID');
    exit();
}

// --------------- Fetch User Data ----------------
$sql = "SELECT * FROM users WHERE id = '$id_to_find'";
$rquery = mysqli_query($conn, $sql);
$result = mysqli_fetch_assoc($rquery);
if (!$result) {
    redirect('user-list.php', 'danger', 'alert-danger', 'User not found');
    exit();
}

// --------------- Fetch All Roles ----------------
$roles = dbSelect('userpermission');

// --------------- Fetch Permissions for Selected Role ----------------
$selectedRoleId = $result['role_id'];
$permissions = [];
if ($selectedRoleId) {
    $roleData = dbSelect('userpermission', "id = $selectedRoleId");
    if (!empty($roleData)) {
        $permissions = json_decode($roleData[0]['permission'], true);
    }
}

?>

<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i>Edit User & Role Management</h1>

<div class="card custom-card">
    <div class="card-header custom-card-header">
        <h4>Edit Details</h4>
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
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($result['username']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-cyan">User Phone Number</label>
                            <input type="text" name="usermobile" class="form-control" value="<?= htmlspecialchars($result['usermobile']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-cyan">User Email Address</label>
                            <input type="text" name="useremail" class="form-control" value="<?= htmlspecialchars($result['useremail']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-cyan">Select Role</label>
                            <select class="form-select" id="selectRole" name="userrole" required>
                                <option value="">-- Choose Role --</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" <?= ($role['id'] == $result['role_id']) ? 'selected' : '' ?>>
                                        <?= str_replace("_", " ", htmlspecialchars($role['user_role'])) ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="addnew">+ Add new role</option>
                            </select>
                        </div>

                        <div class="d-flex align-items-center">
                            <label class="form-label text-cyan me-2">Is Block?</label>
                            <label class="switch">
                                <input type="checkbox" name="userblock" <?= ($result['userblock']) ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>
                        </div>

                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-5">
                    <div class="card custom-card h-100 text-center">
                        <div class="card-header custom-card-header"><?= htmlspecialchars($result['username']) ?></div>

                        <div class="card-body">
                            <div class="add-image-box position-relative m-auto" style="height:150px; width:150px;">
                                <img id="preview"
                                    src="<?= (!empty($result['userphoto']) && file_exists('assets/images/users/' . $result['userphoto'])) ? 'assets/images/users/' . $result['userphoto'] : 'assets/images/users/default.jpg' ?>"
                                    alt="User Photo"
                                    style="height:150px; width:150px; object-fit:cover; border-radius:8px;">

                                <input type="file" name="userphoto" id="userphoto" class="position-absolute h-100 w-100 top-0 start-0 opacity-0" style="cursor:pointer;">

                                <input type="hidden" name="id" value="<?= htmlspecialchars($result['id']) ?>">
                                <input type="hidden" name="old_userphoto" value="<?= htmlspecialchars($result['userphoto']) ?>">
                            </div>
                        </div>

                        <hr class="text-cyan">
                        <div class="card-header custom-card-header text-center pt-0">User Permissions</div>
                        <ol id="permissionsList">
                            <?php if (!empty($permissions)): ?>
                                <?php foreach ($permissions as $perm): ?>
                                    <li><?= htmlspecialchars($perm) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="text-danger">No permissions found for this role.</li>
                            <?php endif; ?>
                        </ol>

                    </div>
                </div>

            </div>

            <div class="mt-4 border-top pt-3">
                <button type="submit" name="update_user" class="btn btn-cyan me-2">
                    <i class="fas fa-save me-2"></i> Update
                </button>
                <a href="user-list.php" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-2"></i> User List
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    // Photo preview
    document.getElementById("userphoto").addEventListener("change", function(event) {
        const file = event.target.files[0];
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        const maxSizeMB = 2;
        if (!allowedTypes.includes(file.type)) {
            alert('Invalid file type. Only JPG, PNG, GIF, WEBP allowed.');
            this.value = '';
            return;
        }

        if (file.size / (1024 * 1024) > maxSizeMB) {
            alert(`File is too large. Max size is ${maxSizeMB} MB.`);
            this.value = '';
            return;
        }

        document.getElementById("preview").src = URL.createObjectURL(file);
    });

    // Load permissions dynamically when role changes
    $('#selectRole').on('change', function() {
        const roleId = $(this).val();
        if (roleId === "addnew") {
            window.location.href = "add_new_role.php";
        } else if (roleId !== "") {
            $.ajax({
                url: 'ajax_handler.php',
                type: 'POST',
                data: {
                    role_id: roleId
                },
                success: function(response) {
                    $('#permissionsList').html(response);
                },
                error: function() {
                    $('#permissionsList').html('<li class="text-danger">Failed to load permissions</li>');
                }
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>