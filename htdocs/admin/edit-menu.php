<?php
$PageTitle = 'Edit Menu';
include 'includes/header.php';
?>
<div class="container-fluid px-4">
    <div class="card-body">
        <?php alertmessage(); ?>
        <?php
        if (isset($_GET['id'])) {
            $menuId = validate($_GET['id']);
            $menuData = dbSelect('menus', "id = '$menuId'", "*", "", "1");
            if ($menuData) {
                $row = $menuData[0]; 
            } else {
                echo "<h5>No Record Found!</h5>";
                exit;
            }
        } else {
            echo "<h5>Something Went Wrong! ID Missing.</h5>";
            exit;
        }
        ?>
        <h1 class="mt-4 text-center">Edit Menu</h1>
        <div class="card custom-card">
            <div class="card custom-card p-2">
                <form action="code.php" method="POST">
                    <input type="hidden" name="menu_id" value="<?= $row['id']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-cyan">Menu Title</label>
                            <input type="text" name="title" value="<?= $row['title']; ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-cyan">Select Page</label>
                            <select name="page_id" class="form-control" required>
                                <option value="">-- Choose a Page --</option>
                                <?php
                                $pages = dbSelect('pages', "page_status = '1'", "id, title");
                                foreach ($pages as $page) {
                                    $selected = ($page['id'] == $row['page_id']) ? 'selected' : '';
                                    echo '<option value="' . $page['id'] . '" ' . $selected . '>' . $page['title'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-cyan">Parent Menu</label>
                            <select name="parent_id" class="form-control">
                                <option value="0">None (Main Menu)</option>
                                <?php
                                $parentMenus = dbSelect('menus', "parent_id = 0", "id, title");
                                foreach ($parentMenus as $p_menu) {
                                    $p_selected = ($p_menu['id'] == $row['parent_id']) ? 'selected' : '';
                                    echo '<option value="' . $p_menu['id'] . '" ' . $p_selected . '>' . $p_menu['title'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label text-cyan">Status</label>
                            <select name="status" class="form-control">
                                <option value="1" <?= $row['status'] == '1' ? 'selected' : ''; ?>>Active (Visible)</option>
                                <option value="0" <?= $row['status'] == '0' ? 'selected' : ''; ?>>Inactive (Hidden)</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" name="update_menu" class="btn btn-cyan w-100">Update Menu</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>