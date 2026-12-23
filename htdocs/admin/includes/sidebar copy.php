<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashbord.php">
            <img src="assets/images/logo.png" alt="Logo" class="sidebar-logo w-100">
        </a>
    </div>
    <ul class="sidebar-nav list-unstyled">
        <li>
            <a href="dashbord.php" class="menu-item">
                <i class="fas fa-tachometer-alt fa-fw"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- User management -->
        <li>
            <a href="#contentSubmenu" data-bs-toggle="collapse" class="menu-item" aria-expanded="true">
                <i class="fa-solid fa-user ms-1"></i>
                <span class="d-flex justify-content-center align-items-center">
                    User Management
                    <i class="fas fa-chevron-down submenu-icon float-end mt-1"></i>
                </span>
            </a>
            <ul class="collapse list-unstyled submenu" id="contentSubmenu">
                <li>
                    <a href="add-user.php" class="menu-item">
                        <i class="fa-solid fa-user-plus"></i> <span>Add User</span>
                    </a>
                </li>
                <li>
                    <a href="user-list.php" class="menu-item">
                        <i class="fa-solid fa-users me-2"></i> <span>All Users</span>
                    </a>
                </li>
                <li>
                    <a href="add_new_role.php" class="menu-item">
                        <i class="fa-solid fa-user-plus"></i> <span>Add New Role</span>
                    </a>
                </li>
                <li>
                    <a href="role-list.php" class="menu-item">
                        <i class="fa-solid fa-users me-2"></i> <span>Role List</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Content management -->
        <li>
            <a href="#contentSubmenu2" data-bs-toggle="collapse" class="menu-item" aria-expanded="true">
                <i class="fas fa-pencil-ruler fa-fw ms-1"></i>
                <span class="d-flex justify-content-center align-items-center">
                    Content Management
                    <i class="fas fa-chevron-down submenu-icon float-end mt-1"></i>
                </span>
            </a>
            <ul class="collapse list-unstyled submenu" id="contentSubmenu2">
                <li>
                    <a href="all-page.php" class="menu-item">
                        <i class="far fa-circle fa-fw me-2"></i> <span>All pages</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="menu-item">
                        <i class="far fa-circle fa-fw me-2"></i> <span>Skills</span>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="#" class="menu-item">
                <i class="fas fa-images fa-fw"></i><span>Media Library</span>
            </a>
        </li>
        <li>
            <a href="#" class="menu-item">
                <i class="fas fa-envelope fa-fw"></i><span>Messages</span>
            </a>
        </li>
        <li>
            <a href="#" class="menu-item">
                <i class="fas fa-user-cog fa-fw"></i><span>Website Settings</span>
            </a>
        </li>
    </ul>
</aside>