<?php include 'head.php';
$result = mysqli_query($conn, "SELECT * FROM website_info ORDER BY id DESC LIMIT 1");
$website = mysqli_fetch_assoc($result);
?>

<header>
    <div class="logo">
        <a class="navbar-brand" href="/"><img src="<?= BASE_URL . 'admin/assets/images/users/' . htmlspecialchars($website['logo'] ?? '') ?>" alt="logo"></a>
    </div>
    <div class="menu-btn"><span></span></div>
    <nav>
        <ul>
            <?php
            $main_menus = dbSelect('menus', "status = 1 AND parent_id = 0", "*", "id ASC");
            if (!empty($main_menus)) {
                foreach ($main_menus as $menu) {
                    $sub_menus = dbSelect('menus', "status = 1 AND parent_id = " . $menu['id'], "*", "id ASC");
                    $route_query = dbSelect('routes', "page_id = " . $menu['page_id'], "url_path", "", "1");
                    $url_path = !empty($route_query) ? ltrim($route_query[0]['url_path'], '/') : "#";
                    $final_url = ($url_path == "#" || $url_path == "/") ? BASE_URL : BASE_URL . $url_path;

                    if (!empty($sub_menus)) {
            ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="" id="dropdown<?= $menu['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= htmlspecialchars($menu['title']) ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dropdown<?= $menu['id'] ?>">
                                <?php foreach ($sub_menus as $sub) {
                                    $sub_route = dbSelect('routes', "page_id = " . $sub['page_id'], "url_path", "", "1");
                                    $sub_path = !empty($sub_route) ? ltrim($sub_route[0]['url_path'], '/') : "#";
                                    $sub_final_url = BASE_URL . $sub_path;
                                ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= $sub_final_url ?>"><?= htmlspecialchars($sub['title']) ?></a>
                                    </li>
                                <?php
                                }
                                ?>
                            </ul>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li>
                            <a href="<?= $final_url ?>"><?= htmlspecialchars($menu['title']) ?> </a>
                        </li>
            <?php
                    }
                }
            }
            ?>
        </ul>
    </nav>
</header>
<?php
/*

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <div class="logo">
            <a class="navbar-brand" href="#"><img src="logo.png" alt=""></a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php
                $main_menus = dbSelect('menus', "status = 1 AND parent_id = 0", "*", "id ASC");
                if (!empty($main_menus)) {
                    foreach ($main_menus as $menu) {
                        $sub_menus = dbSelect('menus', "status = 1 AND parent_id = " . $menu['id'], "*", "id ASC");
                        $route_query = dbSelect('routes', "page_id = " . $menu['page_id'], "url_path", "", "1");
                        $url_path = !empty($route_query) ? ltrim($route_query[0]['url_path'], '/') : "#";
                        $final_url = ($url_path == "#" || $url_path == "/") ? BASE_URL : BASE_URL . $url_path;

                        if (!empty($sub_menus)) {
                ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="" id="dropdown<?= $menu['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= htmlspecialchars($menu['title']) ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdown<?= $menu['id'] ?>">
                                    <?php foreach ($sub_menus as $sub) {
                                        $sub_route = dbSelect('routes', "page_id = " . $sub['page_id'], "url_path", "", "1");
                                        $sub_path = !empty($sub_route) ? ltrim($sub_route[0]['url_path'], '/') : "#";
                                        $sub_final_url = BASE_URL . $sub_path;
                                    ?>
                                        <li><a class="dropdown-item" href="<?= $sub_final_url ?>"><?= htmlspecialchars($sub['title']) ?></a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php
                        } else {
                        ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= $final_url ?>">
                                    <?= htmlspecialchars($menu['title']) ?>
                                </a>
                            </li>
                <?php
                        }
                    }
                }
                ?>
            </ul>
        </div>
    </div>
</nav>


*/
?>