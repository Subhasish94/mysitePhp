<?php
require('../config/function.php');
require('../config/db_helper.php');
require_once('auth.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $PageTitle; ?></title>

    <!-- jquery -->
    <script src="assets/js/jquery-3.7.1.min.js?nocatche=<?php echo time(); ?>"></script>
    <!-- summernote-lite.min.js -->
    <script src="assets/js/summernote-lite.min.js?nocache=<?php echo time(); ?>"></script>
    <!-- bootstrap bundle-->
    <script src="assets/js/bootstrap.bundle.min.js?nocache=<?php echo time(); ?>"></script>
    <link href="assets/css/bootstrap.min.css?nocache=<?php echo time(); ?>" rel="stylesheet">



    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css?nocache=<?php echo time(); ?>">
</head>

<body class="d-flex flex-column">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-container d-flex flex-column flex-grow-1" id="main-container">


        <?php include 'includes/navbar.php'; ?>
        <div class="container-fluid flex-grow-1 p-4">
            <?php if ($PageTitle !== "Dashboard") {
                echo '<button type="button" class="btn btn-outline-danger float-end" onclick="window.history.back()">
                <i class="fas fa-arrow-left me-2"></i> Back
            </button>
             <div class="mb-4" style="clear: both;"></div>
           ';
            }
            ?>
            