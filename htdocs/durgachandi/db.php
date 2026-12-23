<?php
$servername = "sql301.infinityfree.com";
$username = "if0_40370551";
$password = "Qxs5q0vmVV";
$dbname = "if0_40370551_durgachandi_db";
$conn = new mysqli($servername, $username, $password, $dbname, 3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
