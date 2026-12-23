<?php
require '../config/function.php';
require '../config/db_helper.php';

// ========== login ============
if (isset($_POST['login'])) {
    $username = validate($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username != '' && $password != '') {
        $sql = "SELECT * FROM users WHERE username=? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($password, $result['userpassword'])) {
            // Login success
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $result['id'];
            $_SESSION['admin_username'] = $result['username'];
            $_SESSION['last_activity'] = time(); // For session timeout

            header("Location: dashbord.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid username or password";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Please fill all fields";
        header("Location: login.php");
        exit();
    }
}
// ============== Add user ============
if (isset($_POST['save_user'])) {

    $username     = validate($_POST['username'] ?? '');
    $usermobile   = validate($_POST['usermobile'] ?? '');
    $useremail    = validate($_POST['useremail'] ?? '');
    $userpassword = $_POST['userpassword'] ?? '';
    $userrole     = validate($_POST['userrole'] ?? '');

    if ($username != '' && $usermobile != '' && $useremail != '' && $userpassword != '') {

        $userblock = isset($_POST['userblock']) ? 1 : 0;

        // ---------- PHOTO UPLOAD ----------
        $uploadFolder = "assets/images/users/";
        if (!empty($_FILES['userphoto']['name'])) {
            $uploadedFile = handleFileUpload($_FILES['userphoto'], $uploadFolder);
            $userphoto = validate($uploadedFile);
        } else {
            $userphoto = '';
        }

        // ---------- PERMISSIONS ----------
        $userpermission_arr = $_POST['userpermission'] ?? [];
        $userpermission_str = validate(implode(",", $userpermission_arr));

        // ---------- PASSWORD HASH ----------
        $hashedPassword = password_hash($userpassword, PASSWORD_DEFAULT);

        // ---------- PREPARE DATA ARRAY ----------
        $userData = [
            'username'     => $username,
            'usermobile'   => $usermobile,
            'useremail'    => $useremail,
            'userpassword' => $hashedPassword,
            'role_id'      => $userrole,
            'userblock'    => $userblock,
            'userphoto'    => $userphoto,
            'created_at'   => date('Y-m-d H:i:s')
        ];

        // ---------- INSERT USER ----------
        $insertId = dbInsert('users', $userData);

        if ($insertId) {
            // OPTIONAL: Insert permissions into userpermission table if needed
            // foreach ($userpermission_arr as $perm) {
            //     dbInsert('userpermission', ['user_role'=>$userrole, 'permission'=>$perm, 'created_at'=>date('Y-m-d H:i:s')]);
            // }

            redirect('user-list.php', 'success', 'alert-success', 'Successfully member added');
        } else {
            redirect('add-user.php', 'warning', 'alert-warning', 'Something went wrong');
        }
    } else {
        redirect('add-user.php', 'danger', 'alert-danger', 'Please insert all fields');
    }
}
// ========== update user ============
if (isset($_POST['update_user'])) {

    $userId       = intval($_POST['id'] ?? 0);
    $username     = validate($_POST['username'] ?? '');
    $usermobile   = validate($_POST['usermobile'] ?? '');
    $useremail    = validate($_POST['useremail'] ?? '');
    $userrole     = validate($_POST['userrole'] ?? '');
    $userblock    = isset($_POST['userblock']) ? 1 : 0;
    $userpassword = $_POST['userpassword'] ?? '';

    if ($userId > 0 && $username != '' && $usermobile != '' && $useremail != '') {

        // ---------- PHOTO UPLOAD ----------
        $uploadFolder = "assets/images/users/";
        $userphoto = $_POST['old_userphoto'] ?? '';

        if (!empty($_FILES['userphoto']['name'])) {
            $uploadedFile = handleFileUpload($_FILES['userphoto'], $uploadFolder);
            if ($uploadedFile) {
                $userphoto = validate($uploadedFile);

                // Delete old photo
                if (!empty($_POST['old_userphoto']) && file_exists($uploadFolder . $_POST['old_userphoto'])) {
                    unlink($uploadFolder . $_POST['old_userphoto']);
                }
            }
        }

        // ---------- PASSWORD ----------
        $hashedPassword = $userpassword ? password_hash($userpassword, PASSWORD_DEFAULT) : null;

        // ---------- PREPARE DATA ----------
        $updateData = [
            'username'   => $username,
            'usermobile' => $usermobile,
            'useremail'  => $useremail,
            'role_id'    => $userrole,
            'userblock'  => $userblock,
            'userphoto'  => $userphoto
        ];

        if ($hashedPassword) {
            $updateData['userpassword'] = $hashedPassword;
        }

        // ---------- UPDATE USER ----------
        $affected = dbUpdate('users', $updateData, "id = $userId");

        if ($affected) {
            redirect('user-list.php', 'success', 'alert-success', 'User updated successfully');
        } else {
            redirect('edit-user.php?id=' . $userId, 'warning', 'alert-warning', 'Nothing to update');
        }
    } else {
        redirect('edit-user.php?id=' . $userId, 'danger', 'alert-danger', 'Please fill all required fields');
    }
}
// ========= delete user ============
if (isset($_POST['delete_user'])) {

    $userId = intval($_POST['delete_user']);

    if ($userId > 0) {

        // Fetch user photo
        $result = dbSelect('users', "id = $userId");
        if (count($result) > 0) {
            $user = $result[0];
            $photoPath = 'assets/images/users/' . $user['userphoto'];
            if (!empty($user['userphoto']) && file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        // Delete user record
        $deleted = dbDelete('users', "id = $userId");

        if ($deleted) {
            redirect('user-list.php', 'success', 'alert-success', 'User deleted successfully');
        } else {
            redirect('user-list.php', 'warning', 'alert-warning', 'Failed to delete user');
        }
    } else {
        redirect('user-list.php', 'danger', 'alert-danger', 'Invalid user ID');
    }
}
// ======== add perminatiom ============
if (isset($_POST['submitrole'])) {
    $new_user_role = validate($_POST['new_user_role'] ?? '');
    $permissions = $_POST['userpermission'] ?? [];
    $new_user_role = str_replace(' ', '_', $new_user_role);
    $json_permissions = json_encode($permissions);
    if (!empty($json_permissions) && !empty($permissions)) {
        $insert = dbInsert("userpermission", [
            "user_role" => $new_user_role,
            "permission" => $json_permissions
        ]);
        if ($insert) {
            redirect('role-list.php', 'success', 'alert-success', 'Successfully New role added');
        } else {
            redirect('add_new_role.php', 'danger', 'alert-danger', 'Something went wrong');
        }
    } else {
        redirect('add_new_role.php', 'warning', 'alert-warning', 'Fill all the field');
    }
    exit();
}
// ======== edit perminatiom (reddirect) ============
if (isset($_POST['edit_role'])) {
    $role_id = (int) $_POST['edit_role'];
    if ($role_id > 0) {
        header("Location: edit_role.php?id=$role_id");
        exit();
    } else {
        redirect('role-list.php', 'danger', 'alert-danger', "Invalid ID.");
        die();
    }
}
// ======== update_role ============
if (isset($_POST['update_role'])) {
    $role_id = (int) $_POST['edit_role'];
    if ($role_id > 0) {
        $role_name = validate($_POST['role_name']);
        $update_permissions = $_POST['userpermission'] ?? [];
        $update_role_name = str_replace(' ', '_', $role_name);
        $permissions_json = json_encode($update_permissions);
        if (!empty($update_role_name) && !empty($update_permissions)) {
            $updated_data = [
                "role_name" => $update_role_name,
                "permissions" => $permissions_json
            ];
            $Update_list = dbUpdate('userpermission', $updated_data, "id=$role_id");
            if ($Update_list) {
                redirect('role-list.php', 'success', 'alert-success', "Successfully Updated");
            } else {
                redirect('edit_role.php', 'danger', 'alert-danger', "Something went wrong");
            }
        } else {
            redirect('edit_role.php', 'danger', 'alert-danger', "please fill all the field");
            die();
        }
    } else {
        redirect('role-list.php', 'danger', 'alert-danger', "Invalid ID.");
        die();
    }
}
// ======== ḍelete perminatiom ============
if (isset($_POST['delete_role'])) {
    $id = (int)$_POST['delete_role'];
    if ($id > 0) {
        $deleted = dbDelete('userpermission', "id = $id");

        if ($deleted > 0) {
            redirect('role-list.php', 'success', 'alert-success', "Role Deleted.");
            exit;
        } else {
            redirect('role-list.php', 'danger', 'alert-danger', "No role found with this ID.");
        }
    } else {
        redirect('role-list.php', 'danger', 'alert-danger', "Invalid ID.");
    }
    exit();
}
// =============   add page =========
if (isset($_POST['add_page'])) {

    $title           = trim($_POST['title']);
    $slug            = trim($_POST['slug']);
    $metaTitle       = trim($_POST['metaTitle']);
    $metaDescription = trim($_POST['metaDescription']);
    $metaKeywords    = trim($_POST['metaKeywords']);
    $page_status = isset($_POST['page_status']) ? 1 : 0;
    $created_at = date('Y-m-d H:i:s');
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $slug = preg_replace('/-+/', '-', $slug);
    }
    $existing = dbSelect('pages', "slug = '$slug'");
    if (!empty($existing)) {
        redirect('add-page.php', 'warning', 'alert-warning', 'Slug already exists!');
        exit();
    }
    $data = [
        "title"            => $title,
        "slug"             => $slug,
        "meta_title"       => $metaTitle,
        "meta_description" => $metaDescription,
        "meta_keywords"    => $metaKeywords,
        "page_status"      => $page_status,
        "created_at"       => $created_at
    ];
    $page_id = dbInsert("pages", $data);
    if ($page_id) {
        redirect('all-page.php', 'success', 'alert-success', 'Page successfully added');
    } else {
        redirect('add-page.php', 'warning', 'alert-warning', 'Something went wrong');
    }
}
// ================= EDIT PAGE =================
if (isset($_POST['update_page'])) {
    if (!isset($_POST['page_id']) || !is_numeric($_POST['page_id'])) {
        redirect('all-page.php', 'danger', 'alert-danger', 'Invalid page ID.');
        exit;
    }
    $id = (int)$_POST['page_id'];
    if (
        empty($_POST['title']) ||
        empty($_POST['slug']) ||
        empty($_POST['metaTitle']) ||
        empty($_POST['metaDescription']) ||
        empty($_POST['metaKeywords']) ||
        empty($_POST['status'])
    ) {
        redirect('edit-page.php?id=' . $id, 'danger', 'alert-danger', 'All fields are required.');
        exit;
    }
    $data = [
        'title'            => $_POST['title'],
        'slug'             => $_POST['slug'],
        'meta_title'       => $_POST['metaTitle'],
        'meta_description' => $_POST['metaDescription'],
        'meta_keywords'    => $_POST['metaKeywords'],
        'status'           => $_POST['status'],
        'updated_at'       => date('Y-m-d H:i:s')
    ];
    $updated = dbUpdate('pages', $data, "id = $id");
    if ($updated) {
        redirect('all-page.php', 'success', 'alert-success', 'Page updated successfully!');
    } else {
        redirect('edit-page.php?id=' . $id, 'warning', 'alert-warning', 'No changes were made.');
    }
    exit;
}
// ========== DELETE PAGE ==========
if (isset($_POST['delete_page'])) {
    $del_id = (int)$_POST['delete_page'];
    if ($del_id <= 0) {
        redirect('all-page.php', 'danger', 'alert-danger', 'Invalid page ID.');
        exit;
    }
    $page = dbSelect('pages', "id = $del_id");
    if (empty($page)) {
        redirect('all-page.php', 'danger', 'alert-danger', 'Page not found.');
        exit;
    }
    $deleted = dbDelete('pages', "id = $del_id");
    if ($deleted) {
        redirect('all-page.php', 'success', 'alert-success', 'Page deleted successfully.');
    } else {
        redirect('all-page.php', 'danger', 'alert-danger', 'Failed to delete page.');
    }
    exit;
}
// =========== section =========
// =================== ADD SECTION ===================
if (isset($_POST['add_section'])) {
    $page_id      = intval($_POST['page_id']);
    $section_type = trim($_POST['section_type']);
    $position     = intval($_POST['position']);
    $settings     = $_POST['settings'] ?? '[]';
    if ($page_id && $section_type && $position) {

        $data = [
            'page_id'      => $page_id,
            'section_type' => $section_type,
            'position'     => $position,
            'settings'     => $settings,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];
        $insert_id = dbInsert('sections', $data);
        if ($insert_id) {
            redirect('all-section.php', 'success', 'alert-success', 'Section successfully added');
        } else {
            redirect('add-section.php', 'warning', 'alert-warning', 'Something went wrong');
        }
    } else {
        redirect('add-section.php', 'warning', 'alert-warning', 'All fields are required');
    }
}
// ================= update_section
if (isset($_POST['update_section'])) {
    $section_id   = intval($_POST['section_id']);
    $page_id      = intval($_POST['page_id']);
    $section_type = trim($_POST['section_type']);
    $position     = intval($_POST['position']);

    $data = [
        'page_id'      => $page_id,
        'section_type' => $section_type,
        'position'     => $position,
    ];

    $updated = dbUpdate('sections', $data, "id = $section_id");

    if ($updated) {
        redirect('all-section.php', 'success', 'alert-success', 'Section updated successfully.');
    } else {
        redirect("edit-section.php?id=$section_id", 'warning', 'alert-warning', 'No changes made or failed.');
    }
}
// ============ delete_section
if (isset($_GET['delete_section'])) {
    $sectionId = intval($_GET['delete_section']);

    // Delete the section
    $deletedRows = dbDelete('sections', "id = $sectionId");

    if ($deletedRows) {
        redirect('all-section.php', 'success', 'alert-success', 'Section deleted successfully.');
    } else {
        redirect('all-section.php', 'warning', 'alert-warning', 'Section not found or already deleted.');
    }
}
/* ================= ADD FIELDS ================= */
if (isset($_POST['save_fields'])) {
    $section_id = intval($_POST['section_id']);
    $fields_json = $_POST['fields_json'] ?? '[]';
    $deleted_fields = $_POST['deleted_fields'] ?? [];

    $fields = json_decode($fields_json, true);

    // ======= DELETE FIELDS =======
    if (!empty($deleted_fields)) {
        foreach ($deleted_fields as $del_id) {
            $del_id = intval($del_id);
            if ($del_id > 0) {
                dbDelete('fields', "id='$del_id'");
            }
        }
        // REMOVE redirect here - it stops execution
    }

    // ======= ADD/UPDATE FIELDS =======
    foreach ($fields as $f) {
        $name = trim($f['field_name']);
        $type = trim($f['field_type']);
        $value = $f['field_value'] ?? '';
        $required = intval($f['is_required']);

        if (empty($name) || empty($type)) continue;

        // Check if field already exists for this section with the same name & type
        $existing = dbSelect('fields', "section_id='$section_id' AND field_name='$name' AND field_type='$type'", 'id');

        if (!empty($existing)) {
            // UPDATE
            $field_id = $existing[0]['id'];
            dbUpdate('fields', [
                'field_value' => $value,
                'is_required' => $required
            ], "id='$field_id'");
        } else {
            // INSERT
            dbInsert('fields', [
                'section_id' => $section_id,
                'field_name' => $name,
                'field_type' => $type,
                'field_value' => $value,
                'is_required' => $required
            ]);
        }
        // REMOVE redirect here - it stops after first field
    }

    // SINGLE redirect after all processing is done
    redirect("add-field.php?section_id=$section_id", 'success', 'alert-success', 'Fields saved successfully!');
}
