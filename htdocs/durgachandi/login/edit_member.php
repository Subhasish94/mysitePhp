<?php
session_start();
include '../db.php';
$pageTitle = "edit Member";
include 'head.php';
$userid = intval($_GET['id']);
if (isset($_POST['edit_member'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $mobile   = mysqli_real_escape_string($conn, $_POST['mobile']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $about    = mysqli_real_escape_string($conn, $_POST['about']);
    $is_block = isset($_POST['is_block']) ? 0 : 1;
    $update_sql = "UPDATE `users` SET`username` = '$username',`mobile_number` = '$mobile',`role` = '$role',`is_block` = '$is_block',`why_join` = '$about'WHERE `id` = $userid";
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['message'] = "Member add succesful";
        header("Location: edit_member.php?id=$userid");
        exit();
    }
}
$sql = "SELECT * FROM `users` WHERE `id` = $userid";
$query = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($query);
$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>
<?php include 'sidebar.php'; ?>
<div id="main" class="add-member-container">
    <div id="popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>
    <?php
    if ($user) {
    ?>
        <h3 class="add-member-title">Edit Member</h3>
        <form method="post" class="add-member-form" enctype="multipart/form-data">
            <label>Username:</label>
            <input type="text" name="username" value="<?= $user['username'] ?>" class="add-member-input" required>
            <label>Select Role:</label>
            <?= $role  ?>
            <select name="role" class="add-member-input" <?= ($role == "superuser" || $role == "admin") ? '' : 'disabled' ?>>
                <?php
                foreach ($user_roles as $role_name) {
                    $is_selected = ($user['role'] == $role_name) ? 'selected' : '';
                    echo "<option value='$role_name' $is_selected>" . ucfirst($role_name) . "</option>";
                }
                ?>
            </select>
            <label>Mobile number:</label>
            <input type="text" name="mobile" value="<?= $user['mobile_number'] ?>" class="add-member-input" required>
            <label>New Password:</label>
            <input type="password" name="password" class="add-member-input">
            <label>Photo:</label>
            <input type="file" name="photo" class="add-member-input">
            <label>Why join with us?</label>
            <textarea name="about" class="add-member-textarea" required><?= $user['why_join'] ?></textarea>
            <div style="margin: 15px 0;">
                <label>
                    <input type="checkbox" name="is_block" value="1" <?= ($user['is_block'] == 0) ? 'checked' : '' ?>>
                    <strong>Block this user?</strong>
                </label>
            </div>
            <input type="submit" name="edit_member" value="Update Member" class="add-member-submit">
        </form>
    <?php
    } else {
        echo 'No Data Found';
    }
    ?>

</div>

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

<?php include 'footer.php'; ?>