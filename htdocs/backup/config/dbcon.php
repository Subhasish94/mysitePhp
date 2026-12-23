<?php
// define('DB_SERVER', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASSWORD', '');
// define('DB_DATABASE', 'portfolio_cms');

// $conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DATABASE);
// if (!$conn) {
//     die('connection failed' . mysqli_connect_error());
// } else {
//     $MYDBSTATUS = 'portfolio_cms';
// }
// date_default_timezone_set('Asia/Kolkata');
// 
?>


<?php
date_default_timezone_set('Asia/Kolkata');

// Check if we are on localhost or live server
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
    define('DB_DATABASE', 'portfolio_cms');
} else {
    define('DB_SERVER', 'sql301.infinityfree.com');
    define('DB_USER', 'if0_40370551');
    define('DB_PASSWORD', 'Qxs5q0vmVV'); 
    define('DB_DATABASE', 'if0_40370551_subhasish_karmakar');
}

// Create connection using mysqli and constants
$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DATABASE);

// Check connection
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
} else {
    $MYDBSTATUS = DB_DATABASE;
}
?>

