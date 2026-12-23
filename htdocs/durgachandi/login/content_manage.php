<?php
session_start();
include '../db.php';
$pageTitle = "Manage Sections";
include 'head.php';


if (!isset($_SESSION['user']) || $_SESSION['role'] != 'superuser') {
    die("Access Denied");
}

include 'sidebar.php';

// Fetch pages for filter
$pages = $conn->query("SELECT * FROM pages ORDER BY id DESC");

$where = "";
if (isset($_GET['page_slug']) && $_GET['page_slug'] != "") {
    $slug = $_GET['page_slug'];
    $where = "WHERE page_slug='$slug'";
}

$sections = $conn->query("SELECT * FROM sections $where ORDER BY id DESC");
?>

<style>
    /* --- Modal Style --- */
    .preview-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
    }

    .preview-content {
        background: white;
        width: 50%;
        margin: 80px auto;
        padding: 20px;
        border-radius: 8px;
    }

    .preview-close {
        float: right;
        cursor: pointer;
        font-size: 22px;
    }
</style>

<div id="main">
    <h2>Manage All Sections</h2>

    <form method="GET" style="margin-bottom:20px;">
        <label><strong>Filter by Page:</strong></label>
        <select name="page_slug" onchange="this.form.submit()">
            <option value="">All Pages</option>
            <?php while ($p = $pages->fetch_assoc()): ?>
                <option value="<?= $p['page_slug'] ?>"
                    <?= (isset($_GET['page_slug']) && $_GET['page_slug'] == $p['page_slug']) ? 'selected' : '' ?>>
                    <?= $p['page_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">
        <tr style="background:#f3f3f3;">
            <th>ID</th>
            <th>Page</th>
            <th>Section Slug</th>
            <th>Title</th>
            <th>Image</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($s = $sections->fetch_assoc()): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['page_slug'] ?></td>
                <td><?= $s['section_slug'] ?></td>
                <td><?= $s['title'] ?></td>

                <td>
                    <?php if ($s['image']): ?>
                        <img src="../uploads/<?= $s['image'] ?>" height="40">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>

                <td><?= ucfirst($s['status']) ?></td>

                <td>
                    <button type="button"
                        onclick="openPreview('<?= htmlspecialchars(addslashes($s['title'])) ?>',
                                             '<?= htmlspecialchars(addslashes($s['content'])) ?>',
                                             '<?= $s['image'] ?>')">
                        👁 Preview
                    </button>
                    |
                    <a href="section_edit.php?id=<?= $s['id'] ?>">✏ Edit</a> |
                    <a href="delete_section.php?id=<?= $s['id'] ?>" onclick="return confirm('Are you sure?')">🗑 Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>


<!-- =========================
     Preview Modal
========================= -->
<div id="previewModal" class="preview-modal">
    <div class="preview-content">
        <span class="preview-close" onclick="closePreview()">×</span>
        <h2 id="previewTitle"></h2>
        <p id="previewContent"></p>
        <img id="previewImage" src="" style="max-width:100%; margin-top:10px;">
    </div>
</div>


<script>
    function openPreview(title, content, image) {
        document.getElementById("previewTitle").innerHTML = title;
        document.getElementById("previewContent").innerHTML = content;

        if (image) {
            document.getElementById("previewImage").src = "../uploads/" + image;
            document.getElementById("previewImage").style.display = "block";
        } else {
            document.getElementById("previewImage").style.display = "none";
        }

        document.getElementById("previewModal").style.display = "block";
    }

    function closePreview() {
        document.getElementById("previewModal").style.display = "none";
    }
</script>

<?php include 'footer.php'; ?>