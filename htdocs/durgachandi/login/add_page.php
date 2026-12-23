<?php
session_start();
$pageTitle = "Add page";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';
$message = "";

if (isset($_POST['add_page'])) {

    $page_name = trim($_POST['page_name']);
    $slug      = trim($_POST['slug']);
    $section   = trim($_POST['section']);
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $page_name), '-'));
    }
    $sql = "INSERT INTO page (page_name, slug, section) VALUES ('$page_name', '$slug', '$section')";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        $_SESSION['message'] = "New Page added successfully!";
        header("Location: add_page.php");
        exit();
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
        header("Location: add_page.php");
        exit();
    }
}
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

$show_page = "SELECT * FROM page";
$query = mysqli_query($conn, $show_page);
$pages = mysqli_fetch_all($query, MYSQLI_ASSOC);

?>
<div id="main">
    <div id="popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>
    <div class="money-collection-page__container m-auto">
        <hr class="mb-0">
        <h2 class="money-collection-page__title">Add Page</h2>
        <div class="container">
            <form method="POST">
                <label>Page Name</label>
                <input type="text" name="page_name" class="add-member-textarea" required>
                <label>Slug</label>
                <input type="text" name="slug" class="add-member-textarea"required>
                <label>Section</label>
                <div class="custom-dropdown">
                    <div class="dropdown-header">Select Sections</div>
                   <div class="dropdown-list">
                        <?php
                        $section_sql = "SELECT DISTINCT section_name FROM all_sections ORDER BY section_name";
                        $query = mysqli_query($conn, $section_sql);
                        $all_sections = mysqli_fetch_all($query, MYSQLI_ASSOC);
                        foreach ($all_sections as $list) {
                        ?>
                            <label><input type="checkbox" value="<?= $list['section_name'] ?>"> <?= $list['section_name'] ?></label>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <textarea name="section" class="add-member-textarea coment" id="selectedValues" readonly placeholder='["..."]'></textarea>
                <input type="submit" name="add_page" class="btn btn--edit" value="Save page">
            </form>
            <style>
                .custom-dropdown {
                    position: relative;
                    width: 250px;
                    user-select: none;
                    margin-bottom: 10px;
                }

                .dropdown-header {
                    padding: 8px;
                    border: 1px solid #ccc;
                    background-color: #fff;
                    cursor: pointer;
                }

                .dropdown-list {
                    position: absolute;
                    top: 100%;
                    left: 0;
                    right: 0;
                    max-height: 200px;
                    overflow-y: auto;
                    border: 1px solid #ccc;
                    border-top: none;
                    background: #fff;
                    display: none;
                    z-index: 1000;
                }

                .dropdown-list label {
                    display: block;
                    padding: 5px 10px;
                    cursor: pointer;
                }

                .dropdown-list label:hover {
                    background-color: #f1f1f1;
                }
            </style>

            <script>
                const dropdownHeader = document.querySelector('.dropdown-header');
                const dropdownList = document.querySelector('.dropdown-list');
                const textarea = document.getElementById('selectedValues');
                dropdownHeader.addEventListener('click', () => {
                    dropdownList.style.display = dropdownList.style.display === 'block' ? 'none' : 'block';
                });
                document.addEventListener('click', (e) => {
                    if (!e.target.closest('.custom-dropdown')) {
                        dropdownList.style.display = 'none';
                    }
                });

                // Update textarea when checkboxes change
                const checkboxes = dropdownList.querySelectorAll('input[type=checkbox]');
                checkboxes.forEach(cb => {
                    cb.addEventListener('change', () => {
                        const selected = Array.from(checkboxes)
                            .filter(cb => cb.checked)
                            .map(cb => cb.value);
                        textarea.value = JSON.stringify(selected);
                    });
                });
            </script>

        </div>
    </div>
    <div class="all-members-page" style="min-height: auto;">
        <table class="table table-bordered all-members-page__table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Page Name</th>
                    <th>Slug</th>
                    <th>sections</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($pages as $page) {
                ?>
                    <tr>
                        <td><?= $page['id']; ?></td>
                        <td><?= htmlspecialchars($page['page_name']); ?></td>
                        <td><?= $page['slug']; ?></td>
                        <td><?= $page['section']; ?></td>
                        <td>
                            <a class="btn btn--edit" href="edit_page.php?id=<?= $page['id']; ?>">Edit</a>
                            <a class="btn btn--edit" href="add_section.php?id=<?= $page['id']; ?>">section</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <?php
                    if (empty($pages)) {
                    ?>
                        <td colspan="5">No page Found</td>
                    <?php
                    }
                    ?>
                </tr>
            </tfoot>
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