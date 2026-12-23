<?php
session_start();
$pageTitle = "section";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';
$storeval = false;
$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
if (isset($_POST['add_section'])) {
    $page_id = trim($_POST['page_id'] ?? '');
    $section_name = trim($_POST['section_name'] ?? '');
    $field_name = trim($_POST['field_name'] ?? '');
    if (empty($page_id) || empty($section_name) || empty($field_name)) {
        $_SESSION['message'] = "Please fill all fields!";
        $storeval = true;
        header("Location: add_section.php");
        exit();
    }
    $sql = "INSERT INTO all_sections (page_id, section_name, field_name) VALUES ('$page_id', '$section_name', '$field_name')";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        $_SESSION['message'] = "New Section added successfully!";
        header("Location: add_section.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
        header("Location: add_section.php");
        exit();
    }
}

?>
<div id="main">
    <div id="popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>
    <div class="money-collection-page__container m-auto">
        <h2 class="money-collection-page__title">Add section</h2>
        <hr class="mt-0">
        <div class="container">
            <form method="POST">
                <label>Page Name</label>
                <select name="page_id" class="w-100 add-member-textarea" id="" required>
                    <option value="">-Choose Name---</option>
                    <?php
                    $show_page = "SELECT * FROM page";
                    $query = mysqli_query($conn, $show_page);
                    $pages = mysqli_fetch_all($query, MYSQLI_ASSOC);
                    foreach ($pages as $page) {
                    ?>
                        <option value="<?= htmlspecialchars($page['id']); ?>"><?= htmlspecialchars($page['page_name']); ?></option>
                    <?php
                    }
                    ?>
                </select>
                <label for="sections-dropdown">Select php file(section Name)</label>
                <select name="section_name" class="w-100 add-member-textarea" id="sections-dropdown">
                    <option value="">-- Choose File --</option>
                    <?php
                    $directory = "../pages/sections/*.php";
                    $files = glob($directory);
                    foreach ($files as $file) {
                        $fileName = basename($file, ".php");
                        echo "<option value='" . $fileName . "'>" . ($fileName) . "</option>";
                    }
                    ?>
                </select>
                <label>Field name</label>
                <textarea name="field_name" class="add-member-textarea" required><?= htmlspecialchars($field_name); ?></textarea>
                <input type="submit" name="add_section" class="btn btn--edit" value="Save Section">
            </form>
        </div>
    </div>
    <div class="all-members-page" style="min-height: auto;">
        <table class="table table-bordered all-members-page__table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Section Name</th>
                    <th>Page ID & Name</th>
                    <th>Field Name</th>
                    <th>Update Time</th>
                    <th>Status</th>
                    <td>Action</td>
                </tr>
            </thead>
            <?php
            $show_specific_page = false;
            $section_list = [];
            if (isset($_GET['id']) && !empty($_GET['id'])) {
                $page_id = mysqli_real_escape_string($conn, $_GET['id']);
                $page_res = mysqli_query($conn, "SELECT page_name, section FROM page WHERE id = '$page_id'");
                $page_info = mysqli_fetch_assoc($page_res);
                if ($page_info) {
                    $page_display_name = $page_info['page_name'];
                    $section_list = json_decode($page_info['section'] ?? '[]', true) ?: [];
                    $query2 = mysqli_query($conn, "SELECT * FROM all_sections WHERE page_id ='$page_id'");
                    $all_data = mysqli_fetch_all($query2, MYSQLI_ASSOC);
                    $show_specific_page = true;
                }
            }
            if ($show_specific_page) { ?>
                <tbody>
                    <?php if (!empty($all_data)): ?>
                        <?php foreach ($all_data as $row):
                            $is_assigned = in_array($row['section_name'], $section_list);
                            $row_class = $is_assigned ? "text-white" : "bg-warning opacity-50 text-white";
                            $status_text = $is_assigned ? "Active" : "Not Assigned";
                        ?>
                            <tr class="<?= $row_class; ?>">
                                <td><?= $row['id']; ?></td>
                                <td><strong><?= htmlspecialchars(strtoupper($row['section_name'])); ?></strong></td>
                                <td>
                                    <p class='m-0'>Name: <?= htmlspecialchars($page_display_name); ?></p>
                                    <p class='m-0'>ID: <?= $page_id; ?></p>
                                </td>
                                <td><?= htmlspecialchars($row['field_name']); ?></td>
                                <td><?= date("d M Y, h:i A", strtotime($row['update_at'])); ?></td>
                                <td><?= $status_text; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No Sections found for this page.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            <?php
            } else { ?>
                <tbody>
                    <?php
                    $all_sections_query = "SELECT s.*, p.page_name FROM all_sections s LEFT JOIN page p ON s.page_id = p.id";
                    $res = mysqli_query($conn, $all_sections_query);
                    while ($section = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><?= $section['id']; ?></td>
                            <td><?= htmlspecialchars($section['section_name']); ?></td>
                            <td>
                                <p class='m-0'>Page: <?= htmlspecialchars($section['page_name'] ?? 'No Page'); ?></p>
                                <p class='m-0'>ID: <?= $section['page_id']; ?></p>
                            </td>
                            <td><?= htmlspecialchars($section['field_name']); ?></td>
                            <td>
                                <p class="m-0"><?= date("d M Y", strtotime($section['update_at'])); ?></p>
                                <p class="m-0 text-muted" style="font-size: 0.8em;"><?= date("h:i A", strtotime($section['update_at'])); ?></p>
                            </td>
                            <td><span class="badge bg-secondary">Action</span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            <?php } ?>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>

<style>
    .add-member-textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        resize: none;
    }
</style>

<script>
    window.onload = function() {
        var msg = "<?php echo addslashes($message); ?>";
        if (msg !== "") {
            document.getElementById('popup-message').innerText = msg;
            document.getElementById('popup').style.display = 'block';
        }
    };

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }
</script>