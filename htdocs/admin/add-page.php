<?php
$PageTitle = 'Add Page';
include 'includes/header.php';
$slugsData = dbSelect('pages', '', 'title');
$allSlugs = array_column($slugsData, 'title');
$sugges = json_encode($allSlugs);
?>

<div class="card custom-card">
    <div class="card-header custom-card-header">Add New Page</div>
    <div class="card-body">
        <?= alertmessage(); ?>
        <form action="code.php" method="POST" id="pageForm">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="dropdownInput" class="form-label">Title</label>
                        <input type="text" class="form-control validate" id="dropdownInput" name="title" data-error="Title is required">
                        <div class="position-relative">
                            <ul class="dropdown-menu w-100 dropdown-menu-dark" id="dropdownList"></ul>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control validate" id="slug" name="slug" readonly data-error="Slug is required">
                    </div>
                    <div class="mb-3">
                        <label for="metaTitle" class="form-label">Meta Title</label>
                        <input type="text" class="form-control validate" id="metaTitle" name="metaTitle" data-error="Meta title is required">
                    </div>
                    <div class="mb-3">
                        <label for="metaDescription" class="form-label">Meta Description</label>
                        <textarea class="form-control validate" id="metaDescription" name="metaDescription" data-error="Meta description is required"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="metaKeywords" class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control validate" id="metaKeywords" name="metaKeywords" data-error="Meta keywords are required">
                    </div>
                    <div class="mb-3">
                        <div class="d-flex ">
                            <label for="" class="form-label text-cyan me-2">Is Active ? </label>
                            <label class="switch ">
                                <input type="checkbox" name="page_status" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Publish Status</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select validate" id="status" name="status" data-error="Status is required">
                                    <option value="">Select status</option>
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Page Template</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="template" class="form-label">Select Template</label>
                                <select class="form-select validate" id="template" name="template" data-error="Template is required">
                                    <option value="default">Default</option>
                                    <option value="home_view">Home View</option>
                                    <option value="about_view">About View</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card custom-card mb-3">
                        <div class="card-header custom-card-header">Access Level (Middleware)</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="middleware" class="form-label">Select Template</label>
                                <select class="form-select" name="middleware">
                                    <option value="guest">Public (Guest)</option>
                                    <option value="auth">Private (Admin Only)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4 border-top pt-3">
                <button type="submit" class="btn btn-cyan me-2" name="add_page">
                    <i class="fas fa-save me-2"></i> Save
                </button>
                <button type="button" class="btn btn-outline-danger" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </button>
            </div>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

<script>
    const allSlugs = <?= $sugges ?>;
</script>