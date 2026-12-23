<?php
$PageTitle = 'Edit Page';
include 'includes/header.php';

/* ================= FETCH PAGE DATA ================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: page-list.php");
    exit;
}

$pageId = (int)$_GET['id'];

$pageData = dbSelect("pages", "id = $pageId");
if (empty($pageData)) {
    header("Location: page-list.php");
    exit;
}

$page = $pageData[0];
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
                        <div class="dropdown">
                            <label class="form-label">Title</label>
                            <input type="text"
                                class="form-control validate" id="dropdownInput" name="title" value="<?= htmlspecialchars($page['title']); ?>"
                                data-error="Title is required">
                            <ul class="dropdown-menu w-100 dropdown-menu-dark" id="dropdownList"></ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control validate" readonly id="slug" name="slug" value="<?= htmlspecialchars($page['slug']); ?>" data-error="Slug is required">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control validate" name="metaTitle" value="<?= htmlspecialchars($page['meta_title']); ?>"
                            data-error="Meta title is required">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control validate"
                            name="metaDescription"
                            data-error="Meta description is required"><?= htmlspecialchars($page['meta_description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control validate" name="metaKeywords" value="<?= htmlspecialchars($page['meta_keywords']); ?>" data-error="Meta keywords are required">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Publish Status</div>
                        <div class="card-body">
                            <label class="form-label">Status</label>
                            <select class="form-select validate"
                                name="status"
                                data-error="Status is required">
                                <option value="">Select status</option>
                                <option value="draft" <?= ($page['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?= ($page['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                <option value="archived" <?= ($page['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4 border-top pt-3">
                <button type="submit" class="btn btn-cyan me-2" name="update_page">
                    <i class="fas fa-save me-2"></i> Update
                </button>
                <button type="button" class="btn btn-outline-danger" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        let allSlugs = <?= $sugges ?>;
        $('#dropdownInput').on('input keyup', function() {
            let val = $(this).val().toLowerCase();
            let list = '';
            allSlugs.forEach(function(item) {
                if (item.toLowerCase().includes(val) && val !== '') {
                    list += `<li class="px-2 py-1">${item}</li>`;
                }
            });
            $('#dropdownList').html(list).toggle(list !== '');
        });
        $(document).on('click', '#dropdownList li', function() {
            $('#dropdownInput').val($(this).text());
            $('#dropdownList').hide();
        });
        $(document).click(function(e) {
            if (!$(e.target).closest('.dropdown').length) {
                $('#dropdownList').hide();
            }
        });

        $('#dropdownInput').on('keyup change', function() {
            let slug = $(this).val().toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            $('#slug').val(slug);
        });
                
        $('#pageForm').on('submit', function(e) {
            let valid = true;
            $('.validate').each(function() {
                if ($(this).val().trim() === '') {
                    valid = false;
                    $(this).addClass('is-invalid');
                    if (!$(this).next('.invalid-feedback').length) {
                        $(this).after(`<div class="invalid-feedback">${$(this).data('error')}</div>`);
                    }
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                }
            });
            if (!valid) e.preventDefault();
        });

    });
</script>

<?php include 'includes/footer.php'; ?>