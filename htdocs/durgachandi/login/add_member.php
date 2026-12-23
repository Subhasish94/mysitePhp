<?php
session_start();
include '../db.php';
$pageTitle = "Add Member";
include 'head.php';

// 1. Access Control
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'superuser') {
    die("Access Denied");
}

$loggedUser = $_SESSION['user'];
$sessionRole = $_SESSION['role'];

// 2. Handle Messages
$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// 3. Process Form Submission
if (isset($_POST['add_member'])) {
    $mobile   = trim($_POST['mobile']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);
    $about    = trim($_POST['about']);
    $role     = 'member';

    // Basic validation
    if ($mobile == "" || $username == "" || $password == "" || $confirm == "" || $about == "") {
        $_SESSION['message'] = "Please fill all fields.";
        header("Location: add_member.php");
        exit();
    }

    if ($password !== $confirm) {
        $_SESSION['message'] = "Passwords do not match!";
        header("Location: add_member.php");
        exit();
    }

    // Check if username already exists
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $_SESSION['message'] = "Username already exists!";
        header("Location: add_member.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Image Upload Logic
    $photo_name = "";
    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowedExt)) {
            $_SESSION['message'] = "Only JPG, JPEG, PNG files allowed!";
            header("Location: add_member.php");
            exit();
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $_SESSION['message'] = "Image size must be less than 2MB!";
            header("Location: add_member.php");
            exit();
        }

        $photo_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
        $upload_path = "../uploads/members/" . $photo_name;

        // Ensure directory exists
        if (!is_dir("../uploads/members/")) {
            mkdir("../uploads/members/", 0777, true);
        }

        move_uploaded_file($file['tmp_name'], $upload_path);
    }

    // Database Insert
    $sql = "INSERT INTO users (username, password, role, why_join, mobile_number, member_photo, last_active) VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $username, $hashedPassword, $role, $about, $mobile, $photo_name);

    if ($stmt->execute()) {
        $_SESSION['message'] = "New member added successfully!";
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
    }

    header("Location: add_member.php");
    exit();
}
?>

<?php include 'sidebar.php'; ?>

<div id="main" class="add-member-container">
    <div id="popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>

    <h3 class="add-member-title">💼 Add New Member</h3>

    <form method="post" class="add-member-form" enctype="multipart/form-data">
        <label>Username:</label>
        <input type="text" name="username" class="add-member-input" required>
        <label>Mobile number:</label>
        <input type="text" name="mobile" class="add-member-input" required>
        <label>Password:</label>
        <input type="password" name="password" class="add-member-input" required>
       <label>Confirm password:</label>
        <input type="password" name="confirm_password" class="add-member-input" required>
        <label>Photo:</label>
        <input type="file" name="photo" class="add-member-input">
        <label>Why join with us?</label>
        <textarea name="about" class="add-member-textarea" required></textarea>
        <input type="submit" name="add_member" value="Add Member" class="add-member-submit">
    </form>
</div>
<style>
    .add-member-container {
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .add-member-input,
    .add-member-textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
</style>

<script>
    // Show popup if there is a message
    window.onload = function() {
        var msg = "<?php echo addslashes($message); ?>";
        if (msg !== "") {
            document.getElementById('popup-message').innerText = msg;
            document.getElementById('popup').style.display = 'block';
        }
    };

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }
</script>

<?php include 'footer.php'; ?>