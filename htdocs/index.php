<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/dbcon.php';
include 'config/db_helper.php';

if (isset($_GET['url'])) {
    $path = $_GET['url'];
    $request_url = "/" . trim($path, '/');
} else {
    $request_url = "/";
}
$request_url = mysqli_real_escape_string($conn, $request_url);
$tables = "routes r JOIN pages p ON r.page_id = p.id";
$condition = "r.url_path = '$request_url'";
$columns = "r.*, p.template, p.title, p.page_status, p.meta_title, p.meta_description, p.meta_keywords";

$sql = "SELECT $columns FROM $tables WHERE $condition LIMIT 1";
$result = mysqli_query($conn, $sql);
$route_data = mysqli_fetch_assoc($result);

if ($route_data) {
    if (isset($route_data['middleware']) && $route_data['middleware'] == 'auth') {
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: admin/login.php");
            exit();
        }
    }
    if ($route_data['page_status'] == 0) {
        die("<h1 style='text-align:center; margin-top:50px;'>This page is currently disabled.</h1>");
    }
    $pageTitle = $route_data['title'];
    $metaTitle = !empty($route_data['meta_title']) ? $route_data['meta_title'] : $pageTitle;
    $metaDesc  = $route_data['meta_description'];
    $metaKey   = $route_data['meta_keywords'];
    $page_id = $route_data['page_id'];
    $sections = []; 
    $sec_sql = "SELECT * FROM sections WHERE page_id = '$page_id' ORDER BY position ASC";
    $sec_res = mysqli_query($conn, $sec_sql);

    if ($sec_res) {
        while ($s_row = mysqli_fetch_assoc($sec_res)) {
            $sections[] = $s_row;
        }
    }
    $template = !empty($route_data['template']) ? $route_data['template'] : 'default';
    $template_file = "template/pages/" . $template . ".php";

    if (file_exists($template_file)) {
        include 'template/element/header.php';
        include $template_file;
        include 'template/element/footer.php';
    } else {
        echo "Error: Template file missing: " . htmlspecialchars($template_file);
    }
} else {

    header("HTTP/1.0 404 Not Found");
    $pageTitle = "404 - Page Not Found";
    include 'template/element/header.php';
    include 'admin/errors/404.php';
    // echo "<div style='text-align:center; padding:100px;'><h1>404 - Page Not Found</h1><p>Requested URL: " . htmlspecialchars($request_url) . "</p></div>";
    include 'template/element/footer.php';
}
