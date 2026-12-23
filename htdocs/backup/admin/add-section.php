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

            <!-- Section Type -->
            <div class="mb-3">
                <label class="form-label">Section Type</label>
                <select name="section_type" class="form-select validate" data-error="Section type is required" required>
                    <option value="">-- Select Section Type --</option>
                    <option value="Hero">Hero Section</option>
                    <option value="Features">Features Section</option>
                    <option value="ImageContentLeft">Image Left / Content Right</option>
                    <option value="ContentImageRight">Content Left / Image Right</option>
                    <option value="Gallery">Gallery</option>
                    <option value="MapForm">Map + Form</option>
                </select>
            </div>

            <!-- Position -->
            <div class="mb-3">
                <label class="form-label">Position</label>
                <input type="number" name="position" class="form-control validate" value="1" min="1" data-error="Position is required" required>
                <small >Lower number shows first</small>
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
