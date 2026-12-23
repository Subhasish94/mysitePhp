<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['HTTP_HOST'] == 'localhost') {
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
    define('DB_DATABASE', 'subhasish');
    define('BASE_URL', 'http://localhost/portfolio/');
} else {
    define('DB_SERVER', 'sql301.infinityfree.com');
    define('DB_USER', 'if0_40370551');
    define('DB_PASSWORD', 'Qxs5q0vmVV');
    define('DB_DATABASE', 'if0_40370551_subhasish_karmakar');
    define('BASE_URL', 'https://subhasishkarmakar.page.gd/');
    // define("API_SECRET_KEY", "MySuperSecretKey123!");
}
function url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}
$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
