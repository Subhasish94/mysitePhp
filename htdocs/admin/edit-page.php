<?php
$PageTitle = 'Edit Page';
include 'includes/header.php';
/* ================= FETCH PAGE DATA ================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: all-page.php");
    exit;
}
$pageId = (int)$_GET['id'];
$pageData = dbSelect("pages", "id = $pageId");
if (empty($pageData)) {
    header("Location: all-page.php");
    exit;
}
$page = $pageData[0];
$routeData = dbSelect("routes", "page_id = $pageId");
$middleware = !empty($routeData) ? $routeData[0]['middleware'] : 'guest';
$slugsData = dbSelect('pages', '', 'title');
$allSlugs  = array_column($slugsData, 'title');
$sugges    = json_encode($allSlugs);
?>

<div class="card custom-card">
    <div class="card-header custom-card-header">Edit Page</div>
    <div class="card-body">
        <?= alertmessage(); ?>
        <form action="code.php" method="POST" id="pageForm">
            <input type="hidden" name="page_id" value="<?= $page['id']; ?>">

            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control validate" id="dropdownInput" name="title" value="<?= htmlspecialchars($page['title']); ?>" data-error="Title is required">
                        <div class="position-relative">
                            <ul class="dropdown-menu w-100 dropdown-menu-dark" id="dropdownList"></ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control validate" readonly id="slug" name="slug" value="<?= htmlspecialchars($page['slug']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control validate" name="metaTitle" value="<?= htmlspecialchars($page['meta_title']); ?>" data-error="Meta title is required">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control validate" name="metaDescription" data-error="Meta description is required"><?= htmlspecialchars($page['meta_description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control validate" name="metaKeywords" value="<?= htmlspecialchars($page['meta_keywords']); ?>" data-error="Meta keywords are required">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <label class="form-label text-cyan me-3 mb-0">Is Active?</label>
                            <label class="switch">
                                <input type="checkbox" name="page_status" <?= ($page['page_status'] == 1) ? 'checked' : ''; ?>>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Publish Status</div>
                        <div class="card-body">
                            <select class="form-select validate" name="status" data-error="Status is required">
                                <option value="draft" <?= ($page['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?= ($page['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                <option value="archived" <?= ($page['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                    </div>

                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Page Template</div>
                        <div class="card-body">
                            <select class="form-select validate" name="template" data-error="Template is required">
                                <option value="default" <?= ($page['template'] == 'default') ? 'selected' : ''; ?>>Default</option>
                                <option value="home_view" <?= ($page['template'] == 'home_view') ? 'selected' : ''; ?>>Home View</option>
                                <option value="about_view" <?= ($page['template'] == 'about_view') ? 'selected' : ''; ?>>About View</option>
                            </select>
                        </div>
                    </div>

                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Access Level (Middleware)</div>
                        <div class="card-body">
                            <select class="form-select" name="middleware">
                                <option value="guest" <?= ($middleware == 'guest') ? 'selected' : ''; ?>>Public (Guest)</option>
                                <option value="auth" <?= ($middleware == 'auth') ? 'selected' : ''; ?>>Private (Admin Only)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 border-top pt-3">
                <button type="submit" class="btn btn-cyan me-2" name="update_page">
                    <i class="fas fa-save me-2"></i> Update Page
                </button>
                <a href="all-page.php" class="btn btn-outline-danger">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
<script>
    const allSlugs = <?= $sugges ?>;
</script>