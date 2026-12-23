<?php
$PageTitle = 'Manage Fields';
include 'includes/header.php';

/* ---------- VALIDATION ---------- */
if (!isset($_GET['section_id']) || empty($_GET['section_id'])) {
    redirect('all-section.php', 'warning', 'alert-warning', 'Invalid Section');
    exit;
}

$section_id = (int) $_GET['section_id'];
$section = dbSelect('sections', "id='$section_id'")[0] ?? null;

if (!$section) {
    redirect('all-section.php', 'warning', 'alert-warning', 'Section not found');
    exit;
}

/* ---------- PAGE & SECTION INFO ---------- */
$page_id     = $section['page_id'] ?? 0;
$sectionName = $section['section_type'] ?? 'Section';

$page_name = 'Page';
if ($page_id) {
    $pageData = dbSelect('pages', "id='$page_id'", 'title');
    if (!empty($pageData)) $page_name = $pageData[0]['title'];
}

/* ---------- LOAD EXISTING FIELDS ---------- */
$fields = dbSelect('fields', "section_id='$section_id'");
?>

<div class="card custom-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Manage Fields for <span class="text-white"><?= htmlspecialchars($sectionName) ?></span></h4>
        <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary" onclick="window.history.back()">Back</a>
    </div>

    <div class="card-body">
        <?= alertmessage(); ?>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-3">
                <li class="breadcrumb-item">
                    <a href="all-section.php" class="text-decoration-none text-cyan">All Sections</a>
                </li>
                <?php if ($page_id): ?>
                    <li class="breadcrumb-item">
                        <a href="all-section.php?id=<?= $page_id ?>" class="text-decoration-none text-cyan">
                            <?= htmlspecialchars($page_name) ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="breadcrumb-item active text-cyan" aria-current="page"><?= htmlspecialchars($sectionName) ?></li>
            </ol>
        </nav>

        <form method="POST" action="code.php" id="fieldForm">
            <input type="hidden" name="section_id" value="<?= $section_id ?>">
            <input type="hidden" name="fields_json" id="fields_json">
            <div class="fields-container">
                <!-- Existing fields -->
                <?php foreach ($fields as $f): ?>
                    <div class="border p-3 mb-3 each-field">
                        <button type="button" class="btn btn-sm btn-danger float-end mb-2" onclick="deleteField(this, <?= $f['id'] ?>)">Delete</button>

                        <div class="mb-2">
                            <label>Field Name</label>
                            <input class="form-control field-name" value="<?= htmlspecialchars($f['field_name']) ?>" readonly>
                        </div>

                        <div class="mb-2">
                            <label>Field Type</label>
                            <input class="form-control field-type" value="<?= htmlspecialchars($f['field_type']) ?>" readonly>
                        </div>

                        <div class="field-value mb-2">
                            <textarea class="editor field-input"><?= htmlspecialchars($f['field_value']) ?></textarea>
                        </div>

                        <div class="form-check mt-2">
                            <input type="checkbox" class="form-check-input field-required" <?= $f['is_required'] ? 'checked' : '' ?> disabled>
                            <label class="form-check-label">Required</label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="btn btn-primary mt-2" onclick="addField()">+ Add Field</button>
            <button type="submit" class="btn btn-success mt-2" name="save_fields">Save Fields</button>
        </form>
    </div>
</div>

<script>
    let counter = 0;

    /* ---------- ADD NEW FIELD ---------- */
    function addField(data = {}) {
        counter++;
        let name = data.field_name || '';
        let type = data.field_type || '';
        let value = data.field_value || '';
        let required = data.is_required || 0;

        let html = `
    <div class="border p-3 mb-3 each-field">
        <button type="button" class="btn btn-sm btn-danger float-end mb-2" onclick="this.closest('.each-field').remove()">Delete</button>

        <div class="mb-2">
            <label>Field Name</label>
            <input class="form-control field-name" value="${name}">
        </div>

        <div class="mb-2">
            <label>Field Type</label>
            <select class="form-select field-type" onchange="renderInput(this)">
                <option value="">Select</option>
                <option ${type=='Text'?'selected':''}>Text</option>
                <option ${type=='RichText'?'selected':''}>RichText</option>
                <option ${type=='Image'?'selected':''}>Image</option>
                <option ${type=='Map'?'selected':''}>Map</option>
                <option ${type=='Form'?'selected':''}>Form</option>
                <option ${type=='Gallery'?'selected':''}>Gallery</option>
            </select>
        </div>
        <div class="field-value mb-2"></div>
        <div class="form-check mt-2">
            <input type="checkbox" class="form-check-input field-required" ${required?'checked':''}>
            <label class="form-check-label">Required</label>
        </div>
    </div>`;

        document.querySelector('.fields-container').insertAdjacentHTML('beforeend', html);

        let select = document.querySelectorAll('.field-type');
        renderInput(select[select.length - 1], value);
    }

    /* ---------- RENDER INPUT ---------- */
    function renderInput(select, val = '') {
        let box = select.closest('.each-field');
        let area = box.querySelector('.field-value');

        if (select.value === 'RichText' || select.value === 'Text') {
            let uid = 'sn_' + Math.random().toString(36).substr(2, 9);
            area.innerHTML = `<textarea id="${uid}" class="editor field-input">${val}</textarea>`;
            setTimeout(() => {
                editor();
            }, 10);
        } else {
            area.innerHTML = `<textarea class="form-control field-input">${val}</textarea>`;
        }
    }

    /* ---------- DELETE EXISTING FIELD ---------- */
    function deleteField(button, fieldId) {
        if (confirm('Are you sure you want to delete this field?')) {
            // Create a new hidden input for deleted field
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'deleted_fields[]';
            hiddenInput.value = fieldId;
            document.getElementById('fieldForm').appendChild(hiddenInput);
            button.closest('.each-field').remove();
        }
    }

    /* ---------- SUBMIT FORM ---------- */
    // document.getElementById('fieldForm').addEventListener('submit', function() {
    //     let data = [];
    //     document.querySelectorAll('.each-field').forEach(box => {
    //         let name = box.querySelector('.field-name').value;
    //         let type = box.querySelector('.field-type').value;
    //         let required = box.querySelector('.field-required').checked ? 1 : 0;
    //         let input = box.querySelector('.field-input');
    //         let value = $(input).hasClass('note-editor') ? $(input).summernote('code') : input.value;

    //         data.push({
    //             field_name: name,
    //             field_type: type,
    //             field_value: value,
    //             is_required: required
    //         });
    //     });
    //     document.getElementById('fields_json').value = JSON.stringify(data);
    // });
    document.getElementById('fieldForm').addEventListener('submit', function(e) {
        // Don't prevent default

        let data = [];

        document.querySelectorAll('.each-field').forEach(box => {
            let nameInput = box.querySelector('.field-name');
            let typeInput = box.querySelector('.field-type');
            let name = nameInput.value;

            // Get type - could be select or input
            let type = '';
            if (typeInput.tagName === 'SELECT') {
                type = typeInput.value;
            } else {
                type = typeInput.value;
            }

            let required = box.querySelector('.field-required').checked ? 1 : 0;
            let textarea = box.querySelector('.field-input');
            let value = '';

            // Get value from Summernote or regular textarea
            if ($(textarea).hasClass('note-editor')) {
                value = $(textarea).summernote('code');
            } else {
                value = textarea.value;
            }

            data.push({
                field_name: name,
                field_type: type,
                field_value: value,
                is_required: required
            });
        });

        // Set JSON data
        document.getElementById('fields_json').value = JSON.stringify(data);

        // Form will submit normally
    });
    /* ---------- INITIALIZE EXISTING EDITORS ---------- */
    editor();
</script>

<?php include 'includes/footer.php'; ?>