<?php
$PageTitle = 'Role List';
include 'includes/header.php';
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;
$allrole = dbSelect("userpermission", "", "*", "id ASC", "$offset, $limit");
$totalRowsArray = dbSelect("userpermission", "", "COUNT(*) as total");
$total_rows = $totalRowsArray[0]['total'];
$total_pages = ceil($total_rows / $limit);
$max_links = 5;
$start_page = max(1, $page - floor($max_links / 2));
$end_page = min($total_pages, $start_page + $max_links - 1);
$start_page = max(1, $end_page - $max_links + 1);
$activetfooter = "";

?>

<h1 class="mb-4"><i class="fas fa-users-cog text-cyan me-2"></i> Role List</h1>
<div class="card custom-card">
    <?= alertmessage(); ?>
    <div class="card-header custom-card-header d-flex justify-content-between align-items-center">
        Role List
        <a href="add_new_role.php" class="btn btn-sm btn-cyan"><i class="fas fa-user-plus me-1"> </i> Add New Role</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th class="text-cyan">ID</th>
                        <th class="text-cyan">Role Name</th>
                        <th class="text-cyan">Permissions</th>
                        <th class="text-cyan">Created At</th>
                        <th class="text-cyan">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($allrole) > 0) {
                        foreach ($allrole as $role) {
                    ?>
                            <tr>
                                <td><?php echo $role['id']; ?></td>
                                <td><?php echo ucwords(str_replace("_", " ", $role['user_role'])); ?></td>
                                <td>
                                    <?php
                                    $permissions = json_decode($role['permission'], true);
                                    if (is_array($permissions)) {
                                        echo ucwords(str_replace("_", " ", implode(" , ", $permissions)));
                                    } else {
                                        echo $role['permission'];
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d-m-yy', strtotime($role['created_at'])); ?></td>
                                <td>
                                    <span class="btn-group btn-group-sm mt-1" role="group">
                                        <form action="code.php" method="post">
                                            <input type="hidden" name="edit_role" value="<?= $role['id']; ?>">
                                            <button class="btn btn-sm btn-cyan" type="submit">
                                                <i class='fas fa-edit'></i> Edit
                                            </button>
                                        </form>
                                        <form action="code.php" method="POST" class="deleteForm" onsubmit="return false;">
                                            <input type="hidden" name="delete_role" value="<?= $role['id']; ?>"> 
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#passwordConfirmModal">
                                                <i class="fas fa-trash"></i>del
                                            </button>
                                        </form>
                                    </span>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        $activetfooter = true;
                    }
                    ?>
                </tbody>
                <?php
                if ($activetfooter) {
                ?>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-danger text-center">no data found</td>
                        </tr>
                    </tfoot>
                <?php
                }
                ?>
            </table>
            <?php
            if (!($activetfooter) && (!($page >= $total_pages))) {
            ?>
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-sm justify-content-end">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($page > 1) ? '?page=' . ($page - 1) : '#' ?>">Previous</a>
                        </li>
                        <?php for ($i = $start_page; $i <= $end_page; $i++) { ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php } ?>
                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($page < $total_pages) ? '?page=' . ($page + 1) : '#' ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php
            }
            ?>
        </div>
    </div>
</div>


<!-- Password Confirmation Modal -->
<div class="modal fade" id="passwordConfirmModal" tabindex="-1" aria-labelledby="passwordConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title" id="passwordConfirmTitle">Confirm Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="customAlertBody">
                <p>Please enter your password to confirm this action.</p>
                <input type="password" class="form-control" id="confirmPassword" placeholder="Enter your password">
                <span id="passwordError" class="text-danger" style="display:none;">Incorrect password. Please try again.</span>
            </div>
            <div class="modal-footer custom-modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        var password = document.getElementById('confirmPassword').value;
        var correctPassword = '123';
        if (password === correctPassword) {
            document.querySelector('.deleteForm').submit();
            var myModal = new bootstrap.Modal(document.getElementById('passwordConfirmModal'));
            myModal.hide();
        } else {
            document.getElementById('passwordError').style.display = 'block';
        }
    });
</script>