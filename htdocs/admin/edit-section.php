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
            <?php
            $dirPath = $_SERVER['DOCUMENT_ROOT'] . "/portfolio/template/element/section/";
            $files = glob($dirPath . "*.php");
            ?>
            <div class="form-group">
                <label for="section_type">Section Type</label>
                <div class="custom-select-wrapper">
                    <span class="show_section">
                        <span id="selected-label">
                            <?= !empty($section['section_type']) ? $section['section_type'] : "Select Section Type" ?>
                        </span>
                        <ul class="section-list custom-card" style="display:none;">
                            <?php
                            if ($files) {
                                foreach ($files as $file) {
                                    $fileName = basename($file, ".php");
                                    $displayName = (str_replace('-', ' ', $fileName));
                                    $inputId = "sec_" . md5($fileName);
                                    $active = (strtolower($section['section_type']) == strtolower($fileName)) ? "checked" : "";
                            ?>
                                    <li>
                                        <input type="radio" name="section_type"
                                            id="<?= $inputId ?>"
                                            value="<?= $fileName ?>"
                                            <?= $active ?>> <label for="<?= $inputId ?>" class="<?= $active ? 'text-primary font-weight-bold' : '' ?>">
                                            <?= $displayName ?>
                                        </label>
                                    </li>
                            <?php
                                }
                            } else {
                                echo '<li>No sections found</li>';
                            }
                            ?>
                        </ul>
                    </span>
                </div>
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

