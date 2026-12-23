<?php
$PageTitle = 'All Sections';
include 'includes/header.php';
$page_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$limit = 10;
$pageNo = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($pageNo - 1) * $limit;
$conditions = $page_id ? "page_id = $page_id" : "";
$totalSections = count(dbSelect('sections', $conditions));
$totalPages = ceil($totalSections / $limit);
$sections = dbSelect('sections', $conditions, '*', '', "$offset, $limit");
$pages = dbSelect('pages', '', 'id,title');
$pageMap = [];
foreach ($pages as $p) {
    $pageMap[$p['id']] = $p['title'];
}
?>
<div class="card custom-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>
            <?= $page_id ? "Sections for Page: " . htmlspecialchars($pageMap[$page_id] ?? 'Unknown') : "All Sections"; ?>
        </h4>
        <?= (!empty($page_id) && $page_id > 0) ?
            '<a href="all-section.php" class="btn btn-sm btn-cyan">View all Sections</a>' :
            ' <a href="add-section.php" class="btn btn-sm btn-cyan"><i class="fas fa-plus me-1"></i> Add New Section</a>'
        ?>
    </div>

    <div class="card-body">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Page</th>
                    <th>Section Type</th>
                    <th>Position</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sections as $sec): ?>
                    <tr>
                        <td><?= $sec['id']; ?></td>
                        <td><?= htmlspecialchars($pageMap[$sec['page_id']] ?? 'Unknown'); ?></td>
                        <td><?= htmlspecialchars($sec['section_type']); ?></td>
                        <td><?= $sec['position']; ?></td>
                        <td><?= $sec['created_at']; ?></td>
                        <td><?= $sec['updated_at']; ?></td>
                        <td>
                            <span class="btn-group" role="group" aria-label="Actions">
                                <form action="edit-section.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $sec['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-cyan">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </form>
                                <form action="add-field.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="section_id" value="<?= $sec['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-cyan">
                                        <i class="fa-solid fa-angles-right"></i>
                                    </button>
                                </form>
                                <form action="code.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this section?');">
                                    <input type="hidden" name="delete_section" value="<?= $sec['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-end mt-3">
                <div class="btn-group" role="group">
                    <?php
                    $queryParams = $page_id ? "&id=$page_id" : "";
                    $prevPage = max(1, $pageNo - 1);
                    $nextPage = min($totalPages, $pageNo + 1);
                    ?>
                    <a class="btn btn-cyan btn-sm <?= ($pageNo <= 1) ? 'disabled' : ''; ?>" href="?page=<?= $prevPage . $queryParams; ?>">&lt;</a>
                    <?php
                    $start = max(1, $pageNo - 2);
                    $end = min($totalPages, $pageNo + 2);
                    if ($start > 1) {
                        echo '<a class="btn btn-cyan btn-sm" href="?page=1' . $queryParams . '">1</a>';
                        if ($start > 2) echo '<span class="btn btn-cyan border-0 disabled">...</span>';
                    }
                    for ($i = $start; $i <= $end; $i++) {
                        $active = ($i == $pageNo) ? 'active' : '';
                        echo '<a class="btn btn-cyan btn-sm ' . $active . '" href="?page=' . $i . $queryParams . '">' . $i . '</a>';
                    }
                    if ($end < $totalPages) {
                        if ($end < $totalPages - 1) echo '<span class="btn btn-cyan border-0 disabled">...</span>';
                        echo '<a class="btn btn-cyan btn-sm" href="?page=' . $totalPages . $queryParams . '">' . $totalPages . '</a>';
                    }
                    ?>
                    <a class="btn btn-cyan btn-sm <?= ($pageNo >= $totalPages) ? 'disabled' : ''; ?>" href="?page=<?= $nextPage . $queryParams; ?>">&gt;</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>