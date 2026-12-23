<?php
$PageTitle = 'Add Section';
include 'includes/header.php';

// Fetch pages for dropdown
$pages = dbSelect('pages', '', 'id,title', 'title ASC');
?>

<div class="card custom-card">
    <div class="card-header">
        <h4>Add New Section</h4>
    </div>

    <div class="card-body">

        <?= alertmessage(); ?>

        <form action="code.php" method="POST" id="sectionForm">

            <!-- Page -->
            <div class="mb-3">
                <label class="form-label">Select Page</label>
                <select name="page_id" class="form-select validate" data-error="Page is required" required>
                    <option value="">-- Select Page --</option>
                    <?php foreach ($pages as $page): ?>
                        <option value="<?= $page['id']; ?>"><?= htmlspecialchars($page['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php
            $dirPath = $_SERVER['DOCUMENT_ROOT'] . "/template/element/section/";
            $files = glob($dirPath . "*.php");
            ?>

            <div class="form-group">
                <label for="section_type">Section Type</label>
                <div class="custom-select-wrapper">
                    <span class="show_section ">
                        <span id="selected-label ">Select Section Type</span>
                        <ul class="section-list custom-card " style="display:none;">
                            <?php
                            if ($files) {
                                foreach ($files as $file) {
                                    $fileName = basename($file);
                                    $displayName = (str_replace(['.php', '-'], ['', ' '], $fileName));
                                    $inputId = "sec_" . md5($fileName);
                            ?>
                                    <li>
                                        <input type="radio" name="section_type" id="<?= $inputId ?>" value="<?= $displayName ?>">
                                        <label for="<?= $inputId ?>"><?= $displayName ?></label>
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
                <input type="number" name="position" class="form-control validate" value="1" min="1" data-error="Position is required" required>
                <small>Lower number shows first</small>
            </div>

            <!-- Hidden settings input -->
            <input type="hidden" name="settings" value="[]">

            <!-- Submit -->
            <button type="submit" name="add_section" class="btn btn-cyan mt-3">
                <i class="fas fa-save me-2"></i> Save Section
            </button>
            <a href="all-section.php" class="btn btn-outline-secondary mt-3">Cancel</a>

        </form>

    </div>
</div>

<?php include 'includes/footer.php'; ?>