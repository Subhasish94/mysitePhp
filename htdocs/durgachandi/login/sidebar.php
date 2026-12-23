<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: ../index.php?error=login_required");
    exit();
}
$loggedUser = htmlspecialchars($_SESSION['user']);
$role = htmlspecialchars($_SESSION['role']);
?>
<div id="sidebarMenu" class="dashboard-sidebar">
    <span class="dashboard-sidebar__close" onclick="closeNav()">×</span>
        <a href="dashboard.php" class="dashboard-sidebar__link">Dashboard</a>
        <a href="add_member.php" class="dashboard-sidebar__link">Add Member</a>
        <a href="all_users.php" class="dashboard-sidebar__link">All Members</a>
        <a href="pending_list.php" class="dashboard-sidebar__link">Verify Payments</a>
        <span class="dashboard-sidebar__link dropdown-toggle">
            Content Management ▾
            <div class="dashboard-sidebar__sublinks">
                <a href="add_page.php" class="dashboard-sidebar__sublink">➕ Create Page</a>
                <a href="add_section.php" class="dashboard-sidebar__sublink">➕ Add Section</a>
                <a href="section_list.php" class="dashboard-sidebar__sublink">📄 All Sections</a>
                <a href="content_manage.php" class="dashboard-sidebar__sublink">📑 Manage Sections</a>
            </div>
        </span>

    <a href="collect_money.php" class="dashboard-sidebar__link">Add Donor/Payment</a>
    <a href="view_collections.php" class="dashboard-sidebar__link">View Collections</a>
    <a href="logout.php" class="dashboard-sidebar__link">Logout</a>
</div>

<div class="dashboard-header">
    <button class="dashboard-openbtn" onclick="openNav()">☰ Menu</button>
    Dashboard
    <div class="dashboard-user-info">👤 <?= $loggedUser ?> (<?= ucfirst($role) ?>)</div>
</div>
<a href="messages.php" class="dashboard-chat-btn" title="Messages">💬</a>
<div id="dashboard-main">
    <style>
        .dashboard-sidebar__link {
            cursor: pointer;
            display: block;
            padding: 10px;
            color: #fff;
        }

        .dashboard-sidebar__sublinks {
            display: none;
            padding-left: 15px;
        }

        .dashboard-sidebar__sublink {
            display: block;
            padding: 5px 0;
            color: #ddd;
            text-decoration: none;
        }

        .dashboard-sidebar__sublink:hover {
            color: #fff;
        }
    </style>
    

    <script>
        document.querySelector('.dropdown-toggle').addEventListener('click', function() {
            let sublinks = this.querySelector('.dashboard-sidebar__sublinks');

            if (sublinks.style.display === 'block') {
                sublinks.style.display = 'none';
            } else {
                sublinks.style.display = 'block';
            }
        });
    </script>
    <button onclick="window.history.back();" class="btn btn--edit" style="float:right">← Back</button>
    <div style="clear: both;"></div>