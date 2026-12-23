<?php
$PageTitle = 'Manage Fields';
include 'includes/header.php';
$get_sec = isset($_GET['section_id']) ? validate($_GET['section_id']) : 0;
$fields_res = mysqli_query($conn, "SELECT * FROM `fields` WHERE section_id = '$get_sec' ORDER BY id ASC");
$section_id = (int) $get_sec;
$section = dbSelect('sections', "id='$section_id'")[0] ?? null;
$sectionName = $section['section_type'] ?? 'Section';
?>
<?php if ($get_sec) {
?>
    <div class="card custom-card">
        <div class="card-header d-flex justify-content-between">
            <h5>Manage Fields: <?= htmlspecialchars($sectionName) ?></h5>
        </div>
        <?php alertMessage(); ?>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" action="code.php">
                <input type="hidden" value="<?= $get_sec; ?>" name="section_id">
                <div class="fields-container row">
                    <?php
                    $idx = 0;
                    while ($f = mysqli_fetch_assoc($fields_res)):
                        $data = json_decode($f['field_value'], true);
                    ?>
                        <?php if ($f['field_type'] == 'textarea'): ?>
                            <div class="col-lg-6 mb-4 field-row">
                                <div class="card custom-card p-2 h-100">
                                    <label class="fw-bold">Editor Field: <?= $f['field_name']; ?></label>
                                    <input type="text" name="field_title[<?= $idx; ?>]" value="<?= $f['field_name']; ?>" class="form-control mb-2" placeholder="Field Name">
                                    <input type="hidden" name="field_type_marker[<?= $idx; ?>]" value="textarea">
                                    <textarea name="field_content[<?= $idx; ?>]" class="form-control editor"><?= $data['content'] ?? ''; ?></textarea>
                                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="$(this).closest('.field-row').remove()">Delete</button>
                                </div>
                            </div>
                        <?php elseif ($f['field_type'] == 'json'): ?>
                            <div class="col-lg-6 mb-4 field-row">
                                <div class="card custom-card p-2 h-100">
                                    <label class="fw-bold">JSON Raw Field: <?= $f['field_name']; ?></label>
                                    <input type="text" name="field_title[<?= $idx; ?>]" value="<?= $f['field_name']; ?>" class="form-control mb-2" placeholder="JSON Field Name">
                                    <input type="hidden" name="field_type_marker[<?= $idx; ?>]" value="json">
                                    <textarea name="field_json_raw[<?= $idx; ?>]" class="form-control" rows="5" placeholder='{"key": "value"}'><?= $data['json_raw'] ?? ''; ?></textarea>
                                    <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="$(this).closest('.field-row').remove()">Delete</button>
                                </div>
                            </div>
                        <?php elseif ($f['field_type'] == 'gallery'): ?>
                            <div class="col-lg-6 mb-4 field-row">
                                <div class="card custom-card p-2 h-100">
                                    <label class="fw-bold">Gallery: <?= $f['field_name']; ?></label>
                                    <input type="text" name="field_title[<?= $idx; ?>]" value="<?= $f['field_name']; ?>" class="form-control mb-2">
                                    <input type="hidden" name="field_type_marker[<?= $idx; ?>]" value="gallery">
                                    <div class="row row-cols-3 g-2 image-preview-area mt-2">
                                        <?php if (isset($data['images'])) foreach ($data['images'] as $img): ?>
                                            <div class="col item-img">
                                                <div class="position-relative border rounded p-1">
                                                    <img src="uploads/<?= $img; ?>" class="img-fluid rounded" style="height:80px; width:100%; object-fit:cover;">
                                                    <input type="hidden" name="existing_images[<?= $idx; ?>][]" value="<?= $img; ?>">
                                                    <button type="button" class="btn btn-danger btn-sm btn-xs position-absolute top-0 end-0 m-1 remove-img">&times;</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="col btn-add-image border border-info d-flex align-items-center justify-content-center bg-cyan text-white rounded" style="cursor:pointer; height: 89px; " data-row="<?= $idx; ?>"><i class="fas  fa-plus"></i></div>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button>
                                </div>
                            </div>
                        <?php elseif ($f['field_type'] == 'button'): ?>
                            <div class="col-lg-6 mb-4 field-row">
                                <div class="card custom-card p-2 h-100 ">
                                    <label class="fw-bold">Button Name: <?= $f['field_name']; ?></label>
                                    <input type="text" name="field_title[<?= $idx; ?>]" value="<?= $f['field_name']; ?>" class="form-control mb-2">
                                    <input type="hidden" name="field_type_marker[<?= $idx; ?>]" value="button">
                                    <div class="row g-2">
                                        <div class="col-6"><input type="text" name="btn_text[<?= $idx; ?>]" value="<?= $data['text'] ?? ''; ?>" class="form-control" placeholder="Text"></div>
                                        <div class="col-6"><input type="text" name="btn_link[<?= $idx; ?>]" value="<?= $data['link'] ?? ''; ?>" class="form-control" placeholder="Link"></div>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button>
                                </div>
                            </div>
                        <?php elseif ($f['field_type'] == 'map_iframe'): ?>
                            <div class="col-lg-6 mb-4 field-row">
                                <div class="card custom-card ">
                                    <label class="fw-bold text-warning">Map Iframe: <?= $f['field_name']; ?></label>
                                    <input type="text" name="field_title[<?= $idx; ?>]" value="<?= $f['field_name']; ?>" class="form-control mb-2" placeholder="Field Name">
                                    <input type="hidden" name="field_type_marker[<?= $idx; ?>]" value="map_iframe">
                                    <textarea name="field_iframe[<?= $idx; ?>]" class="form-control iframe-input mb-2" rows="3" placeholder="Paste Google Map Iframe..."><?= $data['iframe_code'] ?? ''; ?></textarea>
                                    <div class="map-preview-container border rounded bg-light mb-2 d-flex align-items-center justify-content-center" style="height: 150px; overflow: hidden;">
                                        <?php if (!empty($data['iframe_code'])): ?>
                                            <?= $data['iframe_code']; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Map Preview will appear here</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <input type="text" name="map_address[<?= $idx; ?>]" value="<?= $data['address'] ?? ''; ?>" class="form-control" placeholder="Type Address Manually...">
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="map_lat[<?= $idx; ?>]" value="<?= $data['latitude'] ?? ''; ?>" class="form-control input-lat" placeholder="Lat" readonly>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="map_lng[<?= $idx; ?>]" value="<?= $data['longitude'] ?? ''; ?>" class="form-control input-lng" placeholder="Lng" readonly>
                                        </div>
                                        <input type="hidden" name="map_place[<?= $idx; ?>]" class="input-place" value="<?= $data['place'] ?? ''; ?>">
                                    </div>

                                    <button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete Map</button>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php $idx++;
                    endwhile; ?>
                </div>
                <div class="card custom-card field-btns border-info" style="position:sticky ; bottom:51px;padding:10px; z-index:10;">
                    <div>
                        <button type="button" class="btn btn-outline-primary" onclick="add_textarea()">+ Add Editor</button>
                        <button type="button" class="btn btn-outline-info" onclick="add_json()">+ Add JSON</button>
                        <button type="button" class="btn btn-cyan" onclick="add_gallery()">+ Add Gallery</button>
                        <button type="button" class="btn btn-outline-warning" onclick="add_button_field()">+ Add Button</button>
                        <button type="button" class="btn btn-outline-warning" onclick="add_map_field()">+ Add Map</button>
                        <button type="submit" class="btn btn-outline-success float-end" name="save_fields">Save All Fields</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php
} ?>
<?php include 'includes/footer.php'; ?>
<script>
    let rowCounter = <?= $idx; ?>;

    function add_textarea() {
        $(".fields-container").append(`<div class="col-lg-6 mb-4 field-row"><div class="card custom-card p-2 h-100"> <label class="fw-bold">Field Title: </label><input type="text" name="field_title[${rowCounter}]" class="form-control mb-2" placeholder="Field Title"><input type="hidden" name="field_type_marker[${rowCounter}]" value="textarea"><textarea name="field_content[${rowCounter}]" class="form-control editor" rows="4"></textarea><button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="$(this).closest('.field-row').remove()">Delete</button></div></div>`);
        editor();
        rowCounter++;
    }

    function add_json() {
        $(".fields-container").append(`<div class="col-lg-6 mb-4 field-row"><div class="card custom-card p-2 h-100"><label class="fw-bold">Field Title: </label><input type="text" name="field_title[${rowCounter}]" class="form-control mb-2" placeholder="JSON Key Name"><input type="hidden" name="field_type_marker[${rowCounter}]" value="json"><textarea name="field_json_raw[${rowCounter}]" class="form-control" rows="5" placeholder='{"key": "value"}'></textarea><button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="$(this).closest('.field-row').remove()">Delete</button></div></div>`);
        rowCounter++;
    }

    function add_button_field() {
        $(".fields-container").append(`<div class="col-lg-6 mb-4 field-row"><div class="card custom-card p-2 h-100 "><input type="text" name="field_title[${rowCounter}]" class="form-control mb-2" placeholder="Button ID"><input type="hidden" name="field_type_marker[${rowCounter}]" value="button"><div class="row g-2"><div class="col-6"><input type="text" name="btn_text[${rowCounter}]" class="form-control" placeholder="Text"></div><div class="col-6"><input type="text" name="btn_link[${rowCounter}]" class="form-control" placeholder="Link"></div></div><button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button></div></div>`);
        rowCounter++;
    }

    function add_gallery() {
        $(".fields-container").append(`<div class="col-lg-6 mb-4 field-row"><div class="card custom-card p-2 h-100"><label class="fw-bold">Field Title: </label><input type="text" name="field_title[${rowCounter}]" class="form-control mb-2" placeholder="Gallery Title"><input type="hidden" name="field_type_marker[${rowCounter}]" value="gallery"><div class="row row-cols-3 g-2 image-preview-area mt-2"><div class="col btn-add-image border d-flex align-items-center justify-content-center bg-cyan rounded" style="cursor:pointer; height:89px;" data-row="${rowCounter}"><i class="fas fa-plus"></i></div></div><button type="button" class="btn btn-outline-danger btn-sm mt-3" onclick="$(this).closest('.field-row').remove()">Delete</button></div></div>`);
        rowCounter++;
    }

    function add_map_field() {
        $(".fields-container").append(`
        <div class="col-lg-6 mb-4 field-row">
            <div class="card custom-card ">
                <input type="text" name="field_title[${rowCounter}]" class="form-control mb-2" placeholder="Map Location Name">
                <input type="hidden" name="field_type_marker[${rowCounter}]" value="map_iframe"><textarea name="field_iframe[${rowCounter}]" class="form-control iframe-input mb-2" rows="3" placeholder="Paste Google Map Iframe here..."></textarea><div class="map-preview-container border rounded bg-light mb-2 d-flex align-items-center justify-content-center" style="height: 150px; overflow: hidden;"><span class="text-muted">Map Preview will appear here</span>
                </div>
                <input type="text" name="map_address[${rowCounter}]" class="form-control mb-2" placeholder="Type Address Manually...">
                
                <div class="row g-2">
                    <div class="col-6"><input type="text" name="map_lat[${rowCounter}]" class="form-control input-lat" placeholder="Lat" readonly></div>
                    <div class="col-6"><input type="text" name="map_lng[${rowCounter}]" class="form-control input-lng" placeholder="Lng" readonly></div>
                </div>
                <input type="hidden" name="map_place[${rowCounter}]" class="input-place">
                <button type="button" class="btn btn-outline-danger btn-sm mt-2" onclick="$(this).closest('.field-row').remove()">Delete</button>
            </div>
        </div>
    `);
        rowCounter++;
    }
    $(document).on("input", ".iframe-input , .tts", function() {
        let code = $(this).val();
        let row = $(this).closest('.field-row');
        let previewBox = row.find('.map-preview-container');
        if (code.includes('<iframe')) {
            previewBox.html(code);
            previewBox.find('iframe').css({
                'width': '100%',
                'height': '150px',
                'border': '0'
            });
        } else {
            previewBox.html('<span class="text-cyan">Invalid Iframe Code</span>');
        }
        let srcMatch = code.match(/src="([^"]+)"/);
        if (srcMatch) {
            let src = srcMatch[1];
            let latMatch = src.match(/!3d([-0-9.]+)/);
            let lngMatch = src.match(/!2d([-0-9.]+)/);
            let nameMatch = src.match(/!2s([^!&]+)/);
            row.find('.input-lat').val(latMatch ? latMatch[1] : "");
            row.find('.input-lng').val(lngMatch ? lngMatch[1] : "");
            row.find('.input-place').val(nameMatch ? decodeURIComponent(nameMatch[1].replace(/\+/g, ' ')) : "");
        }
    });
    $(document).on("click", ".btn-add-image", function() {
        let r = $(this).data('row');
        let uid = "f" + Math.floor(Math.random() * 9999);
        $(this).after(`<input type="file" name="media_files[${r}][]" id="${uid}" class="d-none media-input" accept="image/*">`);
        $(`#${uid}`).click();
    });

    $(document).on("change", ".media-input", function() {
        const area = $(this).closest('.image-preview-area');
        if (this.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => area.prepend(`<div class="col item-img"><div class="position-relative border rounded p-1"><img src="${e.target.result}" class="rounded img-fluid" style="height:80px; width:100%; object-fit:cover;"><button type="button" class="btn btn-danger btn-xs position-absolute top-0 end-0 m-1 remove-img">&times;</button></div></div>`);
            reader.readAsDataURL(this.files[0]);
        }
    });

    $(document).on("click", ".remove-img", function() {
        $(this).closest('.item-img').remove();
    });
</script>
