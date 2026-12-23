<?php
$PageTitle = 'Page List';
include 'includes/header.php';
?>

<div class="card custom-card">
    <div class="card-header d-flex justify-content-between">
        Page List
        <a href="add-page.php" class="btn btn-sm btn-cyan"><i class="fas fa-user-plus me-1"></i> Add New Page</a>
    </div>

    <div class="card-body">
        <?= alertmessage(); ?>
        <table class="table table-dark table-hover align-middle" id="page_list">
            <thead>
                <tr>
                    <th class="text-cyan">ID</th>
                    <th class="text-cyan">Title</th>
                    <th class="text-cyan">Slug</th>
                    <th class="text-cyan">Status</th>
                    <th class="text-cyan">Sections</th>
                    <th class="text-cyan">Active</th>
                    <th class="text-cyan">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $limit = 3;
                $pageNo = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
                if ($pageNo < 1) $pageNo = 1;
                $offset = ($pageNo - 1) * $limit;

                $totalRows = dbSelect("pages");
                $totalRecords = count($totalRows);
                $totalPages = ceil($totalRecords / $limit);

                $pages = dbSelect("pages", "", "*", "", "$offset, $limit");

                if (!empty($pages)) {
                    foreach ($pages as $page) {
                        $sections = dbSelect("sections", "page_id = {$page['id']}", "section_type", "position ASC");
                        $sectionNames = array_column($sections, 'section_type');
                ?>
                        <tr>
                            <td><?= $page['id']; ?></td>
                            <td><?= htmlspecialchars($page['title']); ?></td>
                            <td><span class="text-cyan"><?= htmlspecialchars($page['slug']); ?></span></td>
                            <td><?= ucfirst($page['status']); ?></td>
                            <td>
                                <?php if (!empty($sectionNames)) {
                                    echo implode(", ", $sectionNames);
                                } else {
                                    echo "<em>No sections</em>";
                                } ?>
                            </td>
                            <td><?= $page['page_status'] ? '<span class="badge text-bg-primary";>Active</span>' : '<span class="badge text-bg-danger";>Inactive</span>'; ?></td>
                            <td>
                                <span class="btn-group" role="group" aria-label="Actions">
                                    <form action="edit-page.php" method="GET" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $page['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-cyan">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </form>
                                    <form action="all-section.php" method="GET" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $page['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-cyan">
                                            <i class="fa-solid fa-angles-right"></i>
                                        </button>
                                    </form>
                                    <form action="code.php" method="POST" onsubmit="return confirm('Delete this page?');">
                                        <input type="hidden" name="delete_page" value="<?= $page['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">No pages found</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-end mt-3">
                <span class="btn-group" role="group" aria-label="Pagination">
                    <a class="btn btn-cyan btn-sm <?= ($pageNo <= 1) ? 'disabled' : ''; ?>" href="?page=<?= max(1, $pageNo - 1); ?>">&lt;</a>
                    <?php
                    $start = max(1, $pageNo - 2);
                    $end   = min($totalPages, $pageNo + 2);
                    if ($start > 1) {
                        echo '<a class="btn btn-cyan btn-sm" href="?page=1">1</a>';
                        if ($start > 2) echo '<span class="btn btn-cyan border-0 disabled">...</span>';
                    }
                    for ($i = $start; $i <= $end; $i++) {
                        $active = ($i == $pageNo) ? 'active' : '';
                        echo '<a class="btn btn-cyan btn-sm ' . $active . '" href="?page=' . $i . '">' . $i . '</a>';
                    }
                    if ($end < $totalPages) {
                        if ($end < $totalPages - 1) echo '<span class="btn btn-cyan border-0 disabled">...</span>';
                        echo '<a class="btn btn-cyan btn-sm" href="?page=' . $totalPages . '">' . $totalPages . '</a>';
                    }
                    ?>
                    <a class="btn btn-cyan btn-sm <?= ($pageNo >= $totalPages) ? 'disabled' : ''; ?>" href="?page=<?= min($totalPages, $pageNo + 1); ?>">&gt;</a>
                </span>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>