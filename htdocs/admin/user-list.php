<?php
$PageTitle = 'User List';
include 'includes/header.php';

?>

<h1 class="mb-4"><i class="fa-solid fa-users text-cyan me-2"></i>User List</h1>
<div class="card custom-card">
    <?= alertmessage(); ?>
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Registered Users</span>
        <a href="add-user.php" class="btn btn-sm btn-cyan">
            <i class="fas fa-user-plus me-1"></i> Add New User
        </a>
    </div>
    <div class="card-body">
        <?php
        // ---------------- Fetch all users ----------------
        $alluser = dbSelect('users', '', '*', 'id DESC'); // fetch all users
        ?>
        <table class="table table-dark table-hover align-middle" id="userTable">
            <thead>
                <tr>
                    <th class="text-cyan">Photo</th>
                    <th class="text-cyan">Username</th>
                    <th class="text-cyan">Mobile</th>
                    <th class="text-cyan">Email</th>
                    <th class="text-cyan">Role</th>
                    <th class="text-cyan">Block</th>
                    <th class="text-cyan">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($alluser) > 0): ?>
                    <?php foreach ($alluser as $all): ?>
                        <?php
                        $role_name = "No Role";
                        if (!empty($all['role_id'])) {
                            $role = dbSelect('userpermission', "id = {$all['role_id']}", 'user_role');
                            if (!empty($role)) {
                                $role_name = $role[0]['user_role'];
                            }
                        }
                        // ----------------- Photo -----------------
                        $userPhotoPath = 'assets/images/users/' . ($all['userphoto'] ?? '');
                        $photoSrc = (isset($all['userphoto']) && file_exists($userPhotoPath))
                            ? $userPhotoPath
                            : 'assets/images/users/default.jpg';

                        // ----------------- Block Status -----------------
                        $blockStatus = $all['userblock']
                            ? '<span class="text-danger fw-bold">Blocked</span>'
                            : '<span class="text-success fw-bold">Active</span>';
                        ?>
                        <tr>
                            <td>
                                <img src="<?= $photoSrc ?>" alt="<?= htmlspecialchars($all['username']) ?>" width="50" height="50" >
                            </td>
                            <td><?= htmlspecialchars($all['username']) ?></td>
                            <td><?= htmlspecialchars($all['usermobile']) ?></td>
                            <td><?= htmlspecialchars($all['useremail']) ?></td>
                            <td><?= ucwords(str_replace("_", " ", htmlspecialchars($role_name))) ?></td>
                            <td><?= $blockStatus ?></td>
                            <td>
                                <div class="btn-group btn-group-sm mt-1" role="group">
                                    <a href="edit-user.php?id=<?= $all['id']; ?>" class="btn btn-sm btn-cyan">
                                        <i class='fas fa-edit'></i>
                                    </a>
                                    <form action="code.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" style="display:inline;">
                                        <input type="hidden" name="delete_user" value="<?= $all['id']; ?>">
                                        <button class="btn btn-sm btn-danger" type="submit">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-warning">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Optional CSS -->
<style>
    tr img {
        transition: all 0.5s;
    }

    tr:hover img {
        transform: scale(2) translateX(0);
    }
</style>

<!-- DataTable JS -->
<script>
    $(document).ready(function() {
        $('#userTable').DataTable({
            "paging": true,
            "pageLength": 25,
            "lengthChange": false,
            "searching": false,
            "ordering": false,
            "info": false,
            "autoWidth": true
        });
    });
</script>

<?php include 'includes/footer.php'; ?>