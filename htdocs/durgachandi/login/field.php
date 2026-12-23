<?php
session_start();
$pageTitle = "Edit Fields";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';

if (isset($_POST['add_section'])) {
    $page_id = 1; // replace with your actual page id
    $section_id = 1; // replace with your actual section id
    $now = date("Y-m-d H:i:s");

    foreach ($_POST['field_title'] as $index => $title) {
        // Determine content: images or text
        if (!empty($_POST['media_files_name'][$index])) {
            $content = $_POST['media_files_name'][$index]; // array of images
        } else {
            $content = [$_POST['fields'][$index] ?? '']; // text wrapped in array
        }

        // JSON format: [{"field_title": "title"}, [...content...]]
        $jsonData = json_encode([
            ["field_title" => $title],
            $content
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // Check if row already exists
        $check_sql = "SELECT id FROM fields WHERE page_id=$page_id AND section_id=$section_id AND field='" . mysqli_real_escape_string($conn, $title) . "'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            // Update existing row
            $update_sql = "UPDATE fields 
                           SET field_data='" . mysqli_real_escape_string($conn, $jsonData) . "', updated_at='$now' 
                           WHERE page_id=$page_id AND section_id=$section_id AND field='" . mysqli_real_escape_string($conn, $title) . "'";
            mysqli_query($conn, $update_sql);
        } else {
            // Insert new row
            $insert_sql = "INSERT INTO fields (page_id, section_id, field, field_data, updated_at) 
                           VALUES ($page_id, $section_id, '" . mysqli_real_escape_string($conn, $title) . "', '" . mysqli_real_escape_string($conn, $jsonData) . "', '$now')";
            mysqli_query($conn, $insert_sql);
        }
    }

    echo "Fields saved/updated successfully!";
}

?>

<div id="main" class="container my-4">
    <h2 class="mb-3">Edit Fields for Page ID: <?= htmlspecialchars($page_id) ?> | Section ID: <?= htmlspecialchars($section_id) ?></h2>

    <form method="POST" enctype="multipart/form-data" id="dynamic_form">
        <div class="row" id="fields_container">
            <!-- Existing fields will load here if editing -->
        </div>

        <button type="button" class="btn btn-success" id="add_text">Add Text</button>
        <button type="button" class="btn btn-success" id="AddPhoto">Add Photo</button>
        <button type="submit" name="add_section" class="btn btn-primary">Save All</button>
    </form>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

<script>
    let filed_html = `
<div class="col-6 field-row">
    <div class="card custom-card p-2 h-100">
        <label class="fw-bold">Field Title: </label>
        <input type="text" name="field_title[]" class="form-control mb-2" placeholder="Text Title" required>
        <textarea name="fields[]" class="each_field"></textarea>
        <button type="button" class="btn btn-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button>
    </div>
</div>`;

    let EachImgField = `
<div class="col-lg-6 mb-4 field-row">
    <div class="card custom-card p-2 h-100">
        <label class="fw-bold">Field Title: </label>
        <input type="text" name="field_title[]" class="form-control mb-2" placeholder="Gallery Title" required>
        <input type="hidden" name="field_type_marker[]" value="gallery">
        <div class="row row-cols-3 g-2 image-preview-area mt-2">
            <div class="col btn-add-image border d-flex align-items-center justify-content-center rounded" style="cursor:pointer; height:89px;"></div>
        </div>
        <button type="button" class="btn btn-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button>
    </div>
</div>`;

    $("#add_text").click(function() {
        $("#fields_container").append(filed_html);
        editor();
    });

    $("#AddPhoto").click(function() {
        $("#fields_container").append(EachImgField);
    });

    // Initialize Summernote
    function editor() {
        $('.each_field').summernote({
            height: 200,
            toolbar: [
                ['style', ['style', 'h1', 'h2']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    }
    editor();

    // Add Image Button
    $(document).on("click", ".btn-add-image", function() {
        let fieldRowIndex = $(this).closest('.field-row').index();
        let uid = "f" + Math.floor(Math.random() * 9999);
        $(this).after(`<input type="file" name="media_files[${fieldRowIndex}][]" id="${uid}" class="d-none media-input" accept="image/*">`);
        $(`#${uid}`).click();
    });

    // Handle file selection and preview
    $(document).on("change", ".media-input", function() {
        const area = $(this).closest('.image-preview-area');
        const fieldRowIndex = $(this).closest('.field-row').index();
        const input = this;

        if (input.files[0]) {
            const fileName = input.files[0].name;
            const reader = new FileReader();
            reader.onload = (e) => {
                const imgHtml = `
            <div class="col item-img">
                <div class="position-relative border rounded p-1">
                    <img src="${e.target.result}" class="rounded img-fluid" style="height:80px; width:100%; object-fit:cover;">
                    <button type="button" class="btn btn-danger btn-xs position-absolute top-0 end-0 m-1 remove-img">&times;</button>
                    <input type="hidden" name="media_files_name[${fieldRowIndex}][]" value="${fileName}">
                </div>
            </div>`;
                area.prepend(imgHtml);
            };
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Remove Image
    $(document).on("click", ".remove-img", function() {
        $(this).closest('.item-img').remove();
    });
</script>

<style>
    .note-toolbar {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .note-editor.note-frame .note-editing-area .note-editable {
        background-color: #fff7ee !important;
    }

    .note-editor.note-frame .note-editing-area .note-editable img {
        height: 50px;
        width: 50px;
    }
</style>