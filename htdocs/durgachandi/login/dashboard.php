<?php
session_start();
$pageTitle = "Dashboard";
include '../db.php';
include 'head.php';
$sql = "SELECT * FROM users WHERE is_block = 0";
$result = mysqli_query($conn, $sql);
$blocked_users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<?php include 'sidebar.php'; ?>
<h2 class="dashboard-title">Welcome, <?= $loggedUser ?>!</h2>
<?php
if (!empty(array_intersect($user_roles, $allowed_roles))): ?>
    <h2 class="dashboard-subtitle">pending member</h2>
    <table class="dashboard-table">
        <tr>
            <th class="dashboard-th">Photo</th>
            <th class="dashboard-th">username</th>
            <th class="dashboard-th">Mobile Number</th>
            <th class="dashboard-th">Reason for Joining</th>
            <th class="dashboard-th">status</th>
        </tr>
        <?php foreach ($blocked_users as $user) {
        ?> <tr class="dashboard-row">
                <td>
                    <img src="../uploads/members/<?php echo $user['member_photo']; ?>" width="50" height="50">
                </td>
                <td class="dashboard-td"><?php echo htmlspecialchars($user['username']); ?></td>
                <td class="dashboard-td"><?php echo htmlspecialchars($user['mobile_number']); ?></td>
                <td class="dashboard-td"><?php echo htmlspecialchars($user['why_join']); ?></td>
                <td class="dashboard-td">
                    <a href="edit_member.php?id=<?php echo $user['id']; ?>" class="btn btn--edit">edit</a>
                    <a href="delete_member.php?id=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this member?');" class="btn btn--delete">Delete </a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
<?php endif; ?>
<?php include 'userdashboard.php'; ?>
<?php include 'footer.php'; ?>