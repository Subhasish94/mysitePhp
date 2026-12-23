<?php
$PageTitle = 'Add Fields';
include 'includes/header.php';
if (!isset($_GET['section_id']) || empty($_GET['section_id'])) {
    redirect('all-section.php', 'warning', 'alert-warning', 'Invalid Section');
    exit;
}
$section_id = intval($_GET['section_id']);
?>

<div class="card custom-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Add Fields to Section</h4>
        <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary" onclick="window.history.back()">Back</a>
    </div>

    <div class="card-body">



        <?= alertmessage(); ?>
        <nav aria-label="breadcrumb text-cyan">
            <ol class="breadcrumb bg-transparent mb-3">
                <li class="breadcrumb-item">
                    <a href="all-section.php?id=<?= $page_id ?>"
                        class="text-decoration-none text-cyan">
                        All Sections
                    </a>
                </li>
                <li class="breadcrumb-item active text-cyan">
                    </ /?=htmlspecialchars($section_name); ?>
                </li>
            </ol>
        </nav>
        <form action="code.php" method="POST" id="fieldForm">
            <input type="hidden" name="section_id" value="<?= $section_id ?>">
            <input type="hidden" name="fields_json" id="fields_json">
            <div class="fields-container p-0 accordion">

            </div>

            <button type="button" class="btn btn-sm btn-cyan mt-2" onclick="addField()">+ Add New Field</button>

            <div class="mt-4">
                <button type="submit" name="add_fields" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Save Fields
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    $(document).on('click', '.ok', function() {
        $(this).toggleClass("active").next('div').slideToggle(250)
            .closest('li').siblings().find('span').removeClass('active').next('div').slideUp(250);
    })

    let fieldCount = 0;

    function addField() {
        fieldCount++;
        let html = `
        <div id="field_${fieldCount}" class="border border-2 mb-3 p-2 rounded-2">
            <button type="button" class="btn btn-sm btn-danger mb-2 float-end" onclick="removeField('field_${fieldCount}')">
                <i class="fas fa-trash"></i>
            </button>
            
            <div class="ok text-white"style="cursor: pointer;" >Field: ${fieldCount}</div>
            <div class="field-box rounded">
            <hr>
                <div class="mb-2">
                    <label>Field Name</label>
                    <input type="text" class="form-control field-name" placeholder="e.g. Heading, Image, Map">
                </div>
                <div class="mb-2">
                    <label>Field Type</label>
                    <select class="form-select field-type" onchange="renderInput(this)">
                        <option value="">-- Select Type --</option>
                        <option value="Text">Text</option>
                        <option value="Image">Image</option>
                        <option value="RichText">Rich Text</option>
                        <option value="Map">Map</option>
                        <option value="Form">Form</option>
                        <option value="Gallery">Gallery</option>
                    </select>
                </div>
                <div class="mb-2 field-value"></div>
                <div class="form-check mt-2">
                    <input class="form-check-input field-required" type="checkbox" id="checkbox${fieldCount}">
                    <label class="form-check-label" for="checkbox${fieldCount}">Required</label>
                </div>
            </div>
        </div> `;

        $(".fields-container").append(html);
    }


    // REMOVE FIELD
    function removeField(id) {
        document.getElementById(id).remove();
    }

    // RENDER INPUT
    function renderInput(select) {
        let $select = $(select);
        let $container = $select.closest('.field-box');
        let $area = $container.find('.field-value');
        let type = $select.val();

        if (type === ' Image') {
            $area.html('<textarea class="editor field-input"></textarea>');
            editor();
        } else if (type === 'RichText' || type === 'Text') {
            $area.html('<textarea class="editor field-input"></textarea>');
            editor();
        } else if (type === 'Map') {
            $area.html(` <div class="row">
            <div class="col-lg-6"><textarea class="form-control field-input" rows="3"></textarea></div>
            <div class="col-lg-6">
                <iframe 
                    src="https://www.openstreetmap.org/export/embed.html?bbox=88.36,22.56,88.44,22.60" width="100%"height="200">
                </iframe>
            </div>
            
        </div>`);
        } else if (type === 'Form' || type === 'Gallery') {
            $area.html('<textarea class="form-control field-input" rows="3"></textarea>');
        } else {
            $area.html('');
        }
    }

    // BEFORE SUBMIT → BUILD JSON
    document.getElementById("fieldForm").addEventListener("submit", function() {
        let fields = [];
        document.querySelectorAll(".field-box").forEach(box => {
            let name = box.querySelector(".field-name").value.trim();
            let type = box.querySelector(".field-type").value;
            let value = box.querySelector(".field-input")?.value || '';
            let required = box.querySelector(".field-required").checked ? 1 : 0;

            if (name && type) {
                fields.push({
                    field_name: name,
                    field_type: type,
                    field_value: value,
                    is_required: required
                });
            }
        });

        document.getElementById("fields_json").value = JSON.stringify(fields);
    });
</script>

<?php include 'includes/footer.php'; ?>