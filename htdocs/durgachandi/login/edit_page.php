<?php
session_start();
$pageTitle = "Edit page";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: add_page.php");
    exit;
}
$id = (int) $_GET['id'];
$sql = "SELECT * FROM page WHERE id = $id";
$result = mysqli_query($conn, $sql);
$page = mysqli_fetch_assoc($result);
if (!$page) {
    $_SESSION['message'] = "Page not found";
    header("Location: As.php");
    exit;
}
if (isset($_POST['update_page'])) {
    $page_name = mysqli_real_escape_string($conn, trim($_POST['page_name']));
    $slug      = mysqli_real_escape_string($conn, trim($_POST['slug']));
    $section   = mysqli_real_escape_string($conn, trim($_POST['section']));
    $id        = (int) $_GET['id'];
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $page_name), '-'));
    }
    $sql = "UPDATE page SET page_name='$page_name', slug='$slug', section='$section' WHERE id=$id";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        $_SESSION['message'] = "Page Updated successfully!";
        header("Location: add_page.php");
        exit;
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
    }
}

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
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
        <hr class="mb-0">
        <h2 class="money-collection-page__title">Edit Page</h2>
        <div class="container">
            <form method="POST">
                <label>Page Name</label>
                <input type="text" name="page_name" class="add-member-textarea" value="<?= htmlspecialchars($page['page_name']) ?>" required>
                <label>Slug</label>
                <input type="text" name="slug" class="add-member-textarea" value="<?= htmlspecialchars($page['slug']) ?>" required>
                <label>Section</label>
                <textarea name="section" class="add-member-textarea coment" required><?= htmlspecialchars($page['section']); ?></textarea>
                <input type="submit" name="update_page" class="btn btn--edit" value="Update Page">
            </form>
        </div>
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