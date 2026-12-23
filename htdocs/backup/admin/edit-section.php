<?php
$PageTitle = 'Edit Section';
include 'includes/header.php';
$section_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$section_id) {
    redirect('all-section.php', 'warning', 'alert-warning', 'Invalid section ID.');
}
$section = dbSelect('sections', "id = $section_id");
if (empty($section)) {
    redirect('all-section.php', 'warning', 'alert-warning', 'Section not found.');
}
$section = $section[0];
$pages = dbSelect('pages', '', 'id,title', 'title ASC');
?>
<div class="card custom-card">
    <div class="card-header">
        <h4>Edit Section</h4>
    </div>
    <div class="card-body">
        <?= alertmessage(); ?>
        <form action="code.php" method="POST">
            <input type="hidden" name="section_id" value="<?= $section['id']; ?>">
            <div class="mb-3">
                <label class="form-label">Select Page</label>
                <select name="page_id" class="form-select validate" required>
                    <option value="">-- Select Page --</option>
                    <?php foreach ($pages as $page): ?>
                        <option value="<?= $page['id']; ?>" <?= ($page['id'] == $section['page_id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($page['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Section Type</label>
                <select name="section_type" class="form-select validate" required>
                    <option value="">-- Select Section Type --</option>
                    <option value="Hero" <?= ($section['section_type'] == 'Hero') ? 'selected' : ''; ?>>Hero Section</option>
                    <option value="Features" <?= ($section['section_type'] == 'Features') ? 'selected' : ''; ?>>Features Section</option>
                    <option value="ImageContentLeft" <?= ($section['section_type'] == 'ImageContentLeft') ? 'selected' : ''; ?>>Image Left / Content Right</option>
                    <option value="ContentImageRight" <?= ($section['section_type'] == 'ContentImageRight') ? 'selected' : ''; ?>>Content Left / Image Right</option>
                    <option value="Gallery" <?= ($section['section_type'] == 'Gallery') ? 'selected' : ''; ?>>Gallery</option>
                    <option value="MapForm" <?= ($section['section_type'] == 'MapForm') ? 'selected' : ''; ?>>Map + Form</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Position</label>
                <input type="number" name="position" class="form-control validate" value="<?= $section['position']; ?>" min="1" required>
                <small>Lower number shows first</small>
            </div>
            <button type="submit" name="update_section" class="btn btn-cyan mt-3">
                <i class="fas fa-save me-2"></i> Update Section
            </button>
            <a href="all-section.php" class="btn btn-outline-secondary mt-3">Cancel</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
