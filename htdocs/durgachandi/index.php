<!doctype html>
<html lang="bn">
<?php include 'db.php';
$slug = isset($_GET['slug']) ? $_GET['slug'] : '/';
$slug = mysqli_real_escape_string($conn, $slug);
$sql = "SELECT * FROM `page` WHERE `slug` = '$slug' LIMIT 1";
$result = mysqli_query($conn, $sql);
$display_title = "দুর্গাচণ্ডী মন্দির নবরূপায়ণ উদ্যোগ";
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $display_title = $row['page_name'] . " | দুর্গাচণ্ডী মন্দির";
} ?>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo $display_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="frontend/style.css?nocache=<?php echo time(); ?>">
</head>
<body>
    <div id="page">
        <header>
            <div class="logo">🙏 দুর্গাচণ্ডী মন্দির</div>
            <nav>
                <div class="menu-toggle" id="menuToggle">
                    <span></span><span></span><span></span>
                </div>
                <ul>
                    <li><a href="./">হোম</a></li>
                    <li><a href="about">আমাদের সম্পর্কে</a></li>
                    <li><a href="members">সদস্য</a></li>
                    <li><a href="comments">মন্তব্য</a></li>
                    <li class="d-lg-none d-block"><a href="login">লগইন</a></li>
                </ul>
            </nav>
            <a href="login" class="login-btn">লগইন</a>
        </header>

        <?php
        $slug = isset($_GET['slug']) ? $_GET['slug'] : '/';
        $slug = mysqli_real_escape_string($conn, $slug);
        $sql = "SELECT * FROM `page` WHERE `slug` = '$slug' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $page_type = $row['page_type'];
            if ($page_type == 'defult') {
                include 'pages/defult.php';
            } else {
                echo "this is not" . $page_type . " page";
            }
        } else {
            echo "<h1>404 - Page Not Found</h1>";
        }
        ?>
        <footer>
            <div class="links">
                <a href="about">আমাদের সম্পর্কে</a> |
                <a href="members">সদস্য</a> |
                <a href="comments">মন্তব্য</a>
            </div>
            <p>🙏 জয় মা দুর্গাচণ্ডী 🙏 | © 2025 দুর্গাচণ্ডী মন্দির নবরূপায়ণ উদ্যোগ</p>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="frontend/script.js?nocache=<?php echo time(); ?>"></script>

    </div>
</body>

</html>