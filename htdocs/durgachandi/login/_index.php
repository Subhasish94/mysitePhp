<?php
// default page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// allowed pages
$allowed_pages = ['dashboard', 'profile', 'settings', 'logout','pending_list'];

if (in_array($page, $allowed_pages)) {
    include $page . '.php';
} else {
    echo "<h2>404 - Page Not Found</h2>";
}
