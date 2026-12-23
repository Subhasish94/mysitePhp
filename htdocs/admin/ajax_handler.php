<?php
require '../config/function.php';
require '../config/db_helper.php';

if (isset($_POST['role_id'])) {
    $role_id = intval($_POST['role_id']);
    $role = dbSelect('userpermission', "id = $role_id", 'permission');
    if (!empty($role)) {
        $permissions = json_decode($role[0]['permission'], true);
        if (is_array($permissions) && count($permissions) > 0) {
            foreach ($permissions as $perm) {
                echo "<li class='col-6'>" . htmlspecialchars(str_replace("_", " ", $perm)) . "</li>";
            }
        } else {
            echo '<li class="text-center list-unstyled">No permissions found for this role.</li>';
        }
    } else {
        echo '<li class="text-center list-unstyled">Role not found.</li>';
    }
} else {
    echo '<li class="text-center list-unstyled">No role selected.</li>';
}
