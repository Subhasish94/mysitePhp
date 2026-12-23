<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Summernote BS5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">    
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="../assets/style.css?nocache=<?= time() ?>">
</head>

<body>
    <?php
    $loggedUser = htmlspecialchars($_SESSION['user']);
    $role = htmlspecialchars($_SESSION['role']);




    $user_roles = ["superuser", "admin", "manager", "editor", "subscriber", "member"];
    $allowed_roles = ["admin", "superuser", "editor"];
    ?>