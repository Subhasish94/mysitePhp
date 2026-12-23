<?php
if (isset($_SESSION['role_id'])) {
    $name = htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8');
    $admin_id = (int)$_SESSION['admin_id'];
    $rows = dbSelect("users", "id = $admin_id", "*");
    $user = $rows[0];
    $username = htmlspecialchars($user['username']);
    $userphoto = $user['userphoto'];
} else {
}
?>

<nav class="navbar custom-navbar">
    <button class="toggle-btn" id="sidebar-toggle"><i class="fas fa-bars"></i></button>
    <b class="text-cyan">Time :<span class="clock-display" id="live-clock"> </span></b>
    <div class="dropdown profile-dropdown-container">
        <a href="#" class="profile-btn dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown"
            aria-expanded="false">
            <img src="<?= (!empty($user['userphoto']) && file_exists('assets/images/users/' . $user['userphoto'])) ? 'assets/images/users/' . $user['userphoto'] : 'assets/images/logo.png' ?>"
                alt="<?= $name ?>" class="profile-img">
            <span class="d-none d-sm-inline"><?= $name ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark profile-menu" aria-labelledby="profileDropdown">
            <li>
                <form action="edit-user.php?id=<?= $admin_id; ?>&mode=update" method="post">
                    <button class="dropdown-item" name="updtprofile">
                        <i class="fas fa-user-circle fa-fw me-2"></i> Personal Info
                    </button>
                </form>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-fw me-2"></i> Logout</a></li>
        </ul>
    </div>
</nav>