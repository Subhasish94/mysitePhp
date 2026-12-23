<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = mysqli_connect(
    "sql301.infinityfree.com",
    "if0_40370551",
    "Qxs5q0vmVV",
    "if0_40370551_subhasish_karmakar",
    3306
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Kolkata');

// User data
$username = "subhasish";
$mobile   = "9999999999";           // required? use dummy if needed
$email    = "subhasish@test.com";   // required? use dummy
$password = password_hash("12345", PASSWORD_DEFAULT);

// SQL insert (only required columns)
$sql = "INSERT INTO users (username, usermobile, useremail, userpassword)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $username,
    $mobile,
    $email,
    $password
);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ User inserted successfully";
} else {
    echo "❌ Insert error: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
