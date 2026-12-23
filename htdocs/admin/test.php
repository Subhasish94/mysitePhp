<?php
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'subhasish');

$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$conn) {
    die('connection failed' . mysqli_connect_error());
} else {
    $MYDBSTATUS = 'subhasish';
}
date_default_timezone_set('Asia/Kolkata');

?>


<?php
// include your database connection file

// User data
$username = "subhasish";
$plain_password = "12345";

// Hash the password
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// SQL query
$sql = "INSERT INTO users (username, password) VALUES (?, ?)";

// Prepare statement
$stmt = mysqli_prepare($conn, $sql);

// Bind parameters
mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

// Execute
if (mysqli_stmt_execute($stmt)) {
    echo "User inserted successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close statement
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
