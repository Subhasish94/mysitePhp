<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($metaTitle) ? htmlspecialchars($pageTitle) : 'Portfolio'; ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc ?? ''); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKey ?? ''); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>template/element/css/bootstrap.min.css">
    <link rel="shortcut icon" href="<?= BASE_URL ?>template/element/images/fav.png" type="image/x-icon">
    <!-- <script src="<?= BASE_URL ?>template/element/js/tsparticles.bundle.min.js?nocache=<?= time() ?>"></script> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css?nocache=<?= time() ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>template/element/css/style.css?nocache=<?= time() ?>">
    <!-- <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css"> -->


    <!-- Open Graph Meta Tags for WhatsApp, Facebook, LinkedIn -->
    <meta property="og:title" content="Subhasish Karmakar - Frontend Developer | React Specialist">
    <meta property="og:description" content="3+ years experience building responsive web applications using React, JavaScript, and modern frameworks. Open for opportunities and available for immediate joining.">
    <meta property="og:image" content="<?= BASE_URL ?>admin/uploads/gal_1771508028_6997113cd5f9a.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?= BASE_URL ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Subhasish Karmakar Portfolio">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Subhasish Karmakar - Frontend Developer">
    <meta name="twitter:description" content="Expert React Developer looking for frontend opportunities. 3+ years experience.">
    <meta name="twitter:image" content="<?= BASE_URL ?>admin/uploads/gal_1771508028_6997113cd5f9a.png">
</head>

<body class="light-theme">
    <div id="page">
        <div class="d-lg-block d-none">
            <img src="<?= BASE_URL ?>template/element/images/cursor-svg.svg" id="cursorSVG" alt="" class="mw-100 cursor-svg ">
            <img src="<?= BASE_URL ?>template/element/images/cursor-svg-hover.svg" class="cursor-circle" id="cursorCircle">
        </div>

        <div class="social-icon d-none">
            <ul>
                <li>
                    <div class="divInner"></div>
                    <div class="divShadow"></div>
                    <div class="spanTxt iconHome"></div>
                </li>
                <li>
                    <div class="divInner"></div>
                    <div class="divShadow"></div>
                    <div class="spanTxt iconUser"></div>
                </li>
                <li>
                    <div class="divInner"></div>
                    <div class="divShadow"></div>
                    <div class="spanTxt iconSearch"></div>
                </li>
                <li>
                    <div class="divInner"></div>
                    <div class="divShadow"></div>
                    <div class="spanTxt iconMessage"></div>
                </li>
                <li>
                    <div class="divInner"></div>
                    <div class="divShadow"></div>
                    <div class="spanTxt iconShoppingCart"></div>
                </li>
            </ul>
        </div>