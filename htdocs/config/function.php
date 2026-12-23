<?php
// session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'dbcon.php';
// ======= input field validation
function validate($inputdata)
{
    global $conn;
    return mysqli_real_escape_string($conn, $inputdata);
}
// ========== photo upload validation 
function handleFileUpload($file, $folder = "assets/images/")
{
    // Target Folder (you can change from function call)
    $targetDir = $folder;

    // Create folder if not exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    // File details
    $filename = $file['name'];
    $tmpName  = $file['tmp_name'];

    // Secure file name
    $sanitizedFileName = time() . "_" . basename($filename);

    // Path
    $targetFilePath = $targetDir . $sanitizedFileName;

    // Upload
    if (move_uploaded_file($tmpName, $targetFilePath)) {
        return $sanitizedFileName;
    } else {
        return '';
    }
}
// ========redirect function 
function redirect($url, $status, $class, $message)
{
    $_SESSION['status'] = $message;
    $_SESSION['class']  = $class;
    header("Location: $url");
    exit();
}

function alertmessage()
{
    if (isset($_SESSION['status'])) {

        echo '<div class="alert ' . $_SESSION['class'] . ' alert-dismissible fade show" role="alert">
                <strong>' . $_SESSION['status'] . '</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';

        unset($_SESSION['status']);
        unset($_SESSION['class']);
    }
}

?>
