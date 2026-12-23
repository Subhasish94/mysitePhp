<?php
$PageTitle = 'Menu Management';
include 'includes/header.php'; ?>


<div class="card-body">
    <?php alertmessage(); ?>
    <h1 class="mt-4 text-center">Menu Management</h1>
    <hr>
    <div class="card custom-card mt-3">
        <div class="card  custom-card p-2 ">
            <form action="code.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-cyan">Menu Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Home or About Us" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-cyan">Select Page</label>
                        <select name="page_id" class="form-control" required>
                            <option value="">-- Choose a Page --</option>
                            <?php
                            $pages = dbSelect('pages', "page_status = '1'", "id, title");
                            foreach ($pages as $page) {
                                echo '<option value="' . $page['id'] . '">' . $page['title'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-cyan">Parent Menu (For Dropdowns)</label>
                        <select name="parent_id" class="form-control">
                            <option value="0">None (Set as Main Menu)</option>
                            <?php
                            $parentMenus = dbSelect('menus', "parent_id = 0", "id, title");
                            foreach ($parentMenus as $p_menu) {
                                echo '<option value="' . $p_menu['id'] . '">' . $p_menu['title'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-cyan">Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active (Visible)</option>
                            <option value="0">Inactive (Hidden)</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" name="save_menu" class="btn btn-cyan w-100">Save Menu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card custom-card mt-5 mb-5">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Existing Menu List</h5>
        </div>
        <div class="card-body custom">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-cyan">ID</th>
                            <th class="text-cyan">Title</th>
                            <th class="text-cyan">Linked Page</th>
                            <th class="text-cyan">Type</th>
                            <th class="text-cyan">Status</th>
                            <th class="text-cyan">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $menuList = dbSelect('menus', '', '*', 'parent_id ASC, id DESC');
                        if (!empty($menuList)) {
                            foreach ($menuList as $row) {
                        ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><strong><?= $row['title']; ?></strong></td>
                                    <td>
                                        <?php
                                        $pageData = dbSelect('pages', "id = '{$row['page_id']}'", "title", "", "1");
                                        echo !empty($pageData) ? $pageData[0]['title'] : 'No Page Linked';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($row['parent_id'] == 0) {
                                            echo '<span class="badge bg-primary">Main</span>';
                                        } else {
                                            $parentData = dbSelect('menus', "id = '{$row['parent_id']}'", "title", "", "1");
                                            echo '<span class="badge bg-info text-dark">Sub of: ' . ($parentData[0]['title'] ?? 'Deleted') . '</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?= $row['status'] == 1 ? 'Live' : 'Hidden'; ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm mt-1" role="group">
                                            <a href="edit-menu.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-cyan"><i class='fas fa-edit'></i></a>
                                            <form action="code.php" method="POST" style="display:inline;">
                                                <button type="submit" name="delete_menu" value="<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this menu?')"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>