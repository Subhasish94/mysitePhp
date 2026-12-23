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


?>
<div id="main">
    <div class="all-members-page" style="min-height: auto;">
        <h2 class="money-collection-page__title">All section</h2>
        <hr class="mt-0">
        <table class="table table-bordered all-members-page__table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Section Name</th>
                    <th>Page ID & Name</th>
                    <th>Field Name</th>
                    <th>Update Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>           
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
                        <td>
                            <form action="field.php?page_id=<?= $section['page_id']; ?>&product_id=<?= $section['id']; ?>" method="get">
                                <input type="hidden" name="page_id" value="<?= $section['page_id']; ?>">
                                <input type="hidden" name="section-id" value="<?= $section['id']; ?>">
                                <input type="submit" value="Add Member" class="add-member-submit">
                            </form>

                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>           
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