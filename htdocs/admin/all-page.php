<?php
$PageTitle = 'Page List';
include 'includes/header.php';
$limit = 10;
$pageNo = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pageNo < 1) $pageNo = 1;
$offset = ($pageNo - 1) * $limit;
$totalRows = dbSelect("pages");
$totalRecords = count($totalRows);
$totalPages = ceil($totalRecords / $limit);
$pages = dbSelect("pages", "", "*", "", "$offset, $limit");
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
                    <th class="text-cyan">Sections</th>
                    <th class="text-cyan">Status</th>
                    <th class="text-cyan">Active</th>
                    <th class="text-cyan">Access</th>
                    <th class="text-cyan">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($pages)) {
                    foreach ($pages as $page) {
                        $sections = dbSelect("sections", "page_id = {$page['id']}", "section_type", "position ASC");
                        $sectionNames = array_column($sections, 'section_type');
                ?>
                        <tr>
                            <td><?= $page['id']; ?></td>
                            <td><?= htmlspecialchars($page['title']); ?></td>
                            <td><span class="text-cyan"><?= htmlspecialchars($page['slug']); ?></span></td>
                            <td><?= !empty($sectionNames) ? implode(", ", $sectionNames) : "<em>No sections</em>" ?> </td>
                            <td><?= ucfirst($page['status']); ?></td>
                            <td><?= $page['page_status'] ? '<span class="badge text-bg-primary";>Active</span>' : '<span class="badge text-bg-danger";>Inactive</span>'; ?></td>
                            <?php
                            $routeInfo = dbSelect("routes", "page_id = {$page['id']}", "middleware", "", "1");
                            $middleware = !empty($routeInfo) ? $routeInfo[0]['middleware'] : 'guest';
                            ?>
                            <td>
                                <?php if ($middleware == 'auth'): ?>
                                    <span class="badge border border-danger text-danger"><i class="fas fa-lock me-1"></i> Admin</span>
                                <?php else: ?>
                                    <span class="badge border border-success text-success"><i class="fas fa-unlock me-1"></i> Public</span>
                                <?php endif; ?>
                            </td>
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

                                    <?php
                                    if (empty($sectionNames)) {
                                    ?>
                                        <form action="code.php" method="POST" onsubmit="return confirm('Delete this page?');" style="display:inline;">
                                            <input type="hidden" name="delete_page" value="<?= $page['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"> <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php
                                    } else {
                                    ?>
                                        <button type="button" class="btn btn-sm btn-danger opacity-50" disabled title="Delete all sections first">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php
                                    }
                                    ?>
                                </span>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center">No pages found</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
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