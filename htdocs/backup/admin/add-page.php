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
                <!-- LEFT SIDE -->
                <div class="col-lg-8">
                    <!-- Title -->
                    <div class="mb-3">
                        <label for="dropdownInput" class="form-label">Title</label>
                        <input type="text" class="form-control validate" id="dropdownInput" name="title" data-error="Title is required">
                        <ul class="dropdown-menu w-100 dropdown-menu-dark" id="dropdownList"></ul>
                    </div>

                    <!-- Slug -->
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control validate" id="slug" name="slug" readonly data-error="Slug is required">
                    </div>

                    <!-- Meta Title -->
                    <div class="mb-3">
                        <label for="metaTitle" class="form-label">Meta Title</label>
                        <input type="text" class="form-control validate" id="metaTitle" name="metaTitle" data-error="Meta title is required">
                    </div>

                    <!-- Meta Description -->
                    <div class="mb-3">
                        <label for="metaDescription" class="form-label">Meta Description</label>
                        <textarea class="form-control validate" id="metaDescription" name="metaDescription" data-error="Meta description is required"></textarea>
                    </div>

                    <!-- Meta Keywords -->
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

                <!-- RIGHT SIDE -->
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
                                    <option value="archived">Archived</option>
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

<script>
    $(document).ready(function() {
        const allSlugs = <?= $sugges ?>;
        const dropdown = new bootstrap.Dropdown($('#dropdownInput')[0], {
            autoClose: true
        });

        // Dropdown autocomplete
        function updateDropdown() {
            const val = $("#dropdownInput").val().toLowerCase();
            const filtered = allSlugs.filter(item => item.toLowerCase().includes(val));

            const listItems = filtered.map(item => `<li class="px-2">${item}</li>`).join('');
            $("#dropdownList").html(listItems);

            filtered.length ? dropdown.show() : dropdown.hide();
        }

        $("#dropdownInput").on("focus input", updateDropdown);

        $(document).on("click", "#dropdownList li", function() {
            dropdown.hide();
        });

        $(document).click(function(event) {
            if (!$(event.target).closest(".dropdown").length) dropdown.hide();
        });

        // Form validation
        function validateForm(formSelector) {
            let isValid = true;
            $(formSelector).find('.validate').each(function() {
                const value = $(this).val().trim();
                const errorMsg = $(this).data('error');

                if (!value) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                    if (!$(this).next('.invalid-feedback').length) {
                        $(this).after(`<div class="invalid-feedback">${errorMsg}</div>`);
                    }
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                }
            });
            return isValid;
        }

        $('#pageForm').on('submit', function(e) {
            if (!validateForm(this)) e.preventDefault();
        });

        // Slug generation
        $('#dropdownInput').on('keyup change', function() {
            let slug = $(this).val().toLowerCase().trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            $('#slug').val(slug);
        });
    });
</script>

<?php include 'includes/footer.php'; ?>