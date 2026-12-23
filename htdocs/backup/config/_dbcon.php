<?php
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'portfolio_cms');

$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$conn) {
    die('connection failed' . mysqli_connect_error());
} else {
    $MYDBSTATUS = 'portfolio_cms';
}
date_default_timezone_set('Asia/Kolkata');
?>



