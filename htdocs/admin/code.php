<?php
require '../config/function.php';
require '../config/db_helper.php';
function secure($data, $conn)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}
// ========================= login =============
if (isset($_POST['login'])) {
    $username = secure($_POST['username'] ?? '', $conn);
    $password = $_POST['password'] ?? '';
    if ($username != '' && $password != '') {
        $condition = "username = '$username'";
        $user_data = dbSelect('users', $condition, '*', '', '1');
        if (!empty($user_data)) {
            $user = $user_data[0];
            if ($user['userblock'] == 1) {
                $_SESSION['login_error'] = "Your account is temporarily blocked. Please contact support.";
                header("Location: login.php");
                exit;
            }
            if (password_verify($password, $user['userpassword'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['role_id'] = $user['role_id'];
                header("Location: dashbord.php");
                exit;
            }
        }
    } else {
        $_SESSION['login_error'] = "All fields are required.";
        header("Location: login.php");
        exit;
    }
    $_SESSION['login_error'] = "Invalid username or password.";
    header("Location: login.php");
    exit;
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
        // ========= PHOTO UPLOAD =========
        $uploadFolder = "assets/images/users/";
        if (!empty($_FILES['userphoto']['name'])) {
            $uploadedFile = handleFileUpload($_FILES['userphoto'], $uploadFolder);
            $userphoto = validate($uploadedFile);
        } else {
            $userphoto = '';
        }
        // ========= PERMISSIONS =========
        $userpermission_arr = $_POST['userpermission'] ?? [];
        $userpermission_str = validate(implode(",", $userpermission_arr));
        $hashedPassword = password_hash($userpassword, PASSWORD_DEFAULT);

        // ========= PREPARE DATA ARRAY =========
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
    exit;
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

        // ========= PHOTO UPLOAD =========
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
        $hashedPassword = $userpassword ? password_hash($userpassword, PASSWORD_DEFAULT) : null;
        $updateData = [
            'username'   => $username,
            'usermobile' => $usermobile,
            'useremail'  => $useremail,
            'role_id'    => $userrole,
            'userblock'  => $userblock,
            'userphoto'  => $userphoto,
        ];
        if ($hashedPassword) {
            $updateData['userpassword'] = $hashedPassword;
        }

        // ========= UPDATE USER =========
        $affected = dbUpdate('users', $updateData, "id = $userId");
        $editPage = 'edit-user.php?id=' . $userId;
        if (isset($_GET['mode']) && $_GET['mode'] === 'update') {
            $editPage .= '&mode=update';
        }
        if ($affected) {
            if (isset($_GET['mode']) && $_GET['mode'] === 'update') {
                redirect($editPage, 'success', 'alert-success', 'Profile updated successfully');
            } else {
                redirect('user-list.php', 'success', 'alert-success', 'User updated successfully');
            }
        } else {
            redirect($editPage, 'warning', 'alert-warning', 'Nothing to update');
        }
    } else {
        $errorPage = 'edit-user.php?id=' . $userId;
        if (isset($_GET['mode']) && $_GET['mode'] === 'update') {
            $errorPage .= '&mode=update';
        }
        redirect($errorPage, 'danger', 'alert-danger', 'Please fill all required fields');
    }
    exit;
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
    exit;
}

// ======== Block perminatiom ============
$btnclick = isset($_POST['block_permissionsr']) && !empty($_POST['updatepermissions']);
if ($btnclick) {
    $checkedPermissions = $_POST['updatepermissions'];
    $jsonChecked = json_encode($checkedPermissions);
    $updatedroledata = [
        'block_permission' => $jsonChecked,
    ];
    $updatedrole = dbUpdate('admin', $updatedroledata, "id = 1");
    if ($updatedrole) {
        redirect('add_new_role.php', 'success', 'alert-success', 'Successfully New role added');
    } else {
        redirect('add_new_role.php', 'danger', 'alert-danger', 'Something went wrong');
    }
    exit;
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
    exit;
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
    exit;
}
// ======== update_role ============
if (isset($_POST['update_role'])) {
    // 1. Sanitize Inputs
    $role_id = (int) $_POST['role_id'];
    $role_name = validate($_POST['role_name']);
    $permissions_array = $_POST['userpermission'] ?? [];
    if ($role_id > 0) {
        $clean_role_name = str_replace(' ', '_', strtolower($role_name));
        $json_permissions = json_encode($permissions_array);
        if (!empty($clean_role_name)) {
            $updated_data = [
                "user_role"  => $clean_role_name,
                "permission" => $json_permissions
            ];
            $update_result = dbUpdate('userpermission', $updated_data, "id=$role_id");

            if ($update_result !== false) {
                redirect('role-list.php', 'success', 'alert-success', "Role updated successfully.");
            } else {
                redirect("edit-role.php?id=$role_id", 'danger', 'alert-danger', "Database error occurred.");
            }
        } else {
            redirect("edit-role.php?id=$role_id", 'danger', 'alert-danger', "Role name cannot be empty.");
        }
    } else {
        redirect('role-list.php', 'danger', 'alert-danger', "Invalid Request.");
    }
    exit;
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
    exit;
}
// =============   add page =========
if (isset($_POST['add_page'])) {
    $title           = trim($_POST['title']);
    $slug            = trim($_POST['slug']);
    $metaTitle       = trim($_POST['metaTitle']);
    $metaDescription = trim($_POST['metaDescription']);
    $metaKeywords    = trim($_POST['metaKeywords']);
    $status          = $_POST['status'];
    $template        = $_POST['template'];
    $middleware      = $_POST['middleware'];
    $page_status     = isset($_POST['page_status']) ? 1 : 0;
    $created_at      = date('Y-m-d H:i:s');
    $existing = dbSelect('pages', "slug = '$slug'");
    if (!empty($existing)) {
        redirect('add-page.php', 'warning', 'alert-warning', 'Slug (URL) already exists! Please try another.');
        exit;
    }
    $pageData = [
        "title"            => $title,
        "slug"             => $slug,
        "template"         => $template,
        "meta_title"       => $metaTitle,
        "meta_description" => $metaDescription,
        "meta_keywords"    => $metaKeywords,
        "status"           => $status,
        "page_status"      => $page_status,
        "created_at"       => $created_at
    ];
    $page_id = dbInsert("pages", $pageData);
    if ($page_id) {
        $routeData = [
            "url_path"   => "/" . ltrim($slug, '/'),
            "page_id"    => $page_id,
            "method"     => 'GET',
            "middleware" => $middleware
        ];
        dbInsert("routes", $routeData);
        redirect('all-page.php', 'success', 'alert-success', 'Great! Page and Route created successfully.');
    } else {
        redirect('add-page.php', 'danger', 'alert-danger', 'Oops! Something went wrong while saving the page.');
    }
    exit;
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
        empty($_POST['status']) ||
        empty($_POST['template'])
    ) {
        redirect('edit-page.php?id=' . $id, 'danger', 'alert-danger', 'Important fields are required.');
        exit;
    }
    $data = [
        'title'            => trim($_POST['title']),
        'slug'             => trim($_POST['slug']),
        'template'         => $_POST['template'],
        'meta_title'       => trim($_POST['metaTitle']),
        'meta_description' => trim($_POST['metaDescription']),
        'meta_keywords'    => trim($_POST['metaKeywords']),
        'status'           => $_POST['status'],
        'page_status'      => isset($_POST['page_status']) ? 1 : 0,
        'updated_at'       => date('Y-m-d H:i:s')
    ];
    $updated = dbUpdate('pages', $data, "id = $id");
    $routeData = [
        "url_path"   => "/" . ltrim(trim($_POST['slug']), '/'),
        "middleware" => $_POST['middleware']
    ];
    dbUpdate('routes', $routeData, "page_id = $id");
    if ($updated) {
        redirect('all-page.php', 'success', 'alert-success', 'Page and Route updated successfully!');
    } else {
        redirect('all-page.php', 'info', 'alert-info', 'Page saved (No major changes detected).');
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
    dbDelete('routes', "page_id = $del_id");
    $deleted = dbDelete('pages', "id = $del_id");
    if ($deleted) {
        redirect('all-page.php', 'success', 'alert-success', 'Page and its route deleted successfully.');
    } else {
        redirect('all-page.php', 'danger', 'alert-danger', 'Failed to delete page.');
    }
    exit;
}
// ========== Add Menu  ==========
if (isset($_POST['save_menu'])) {
    $data = [
        'title'     => validate($_POST['title']),
        'page_id'   => validate($_POST['page_id']),
        'parent_id' => validate($_POST['parent_id']),
        'status'    => validate($_POST['status'])
    ];
    $result = dbInsert('menus', $data);
    if ($result) {
        redirect('add-menu.php', 'success', 'alert-success', 'Menu added successfully!');
    } else {
        redirect('add-menu.php', 'error', 'alert-danger', 'Something went wrong!');
    }
}
// ========== Update Menu  ==========
if (isset($_POST['update_menu'])) {
    $menu_id = validate($_POST['menu_id']);
    $data = [
        'title'     => validate($_POST['title']),
        'page_id'   => validate($_POST['page_id']),
        'parent_id' => validate($_POST['parent_id']),
        'status'    => validate($_POST['status'])
    ];
    $result = dbUpdate('menus', $data, "id = '$menu_id'");
    if ($result >= 0) {
        redirect('add-menu.php', 'success', 'alert-success', 'Menu updated successfully!');
    } else {
        redirect('add-menu.php', 'error', 'alert-danger', 'Failed to update menu.');
    }
    exit;
}
// ========== Delete Menu  ==========
if (isset($_POST['delete_menu'])) {
    $id = validate($_POST['delete_menu']);
    $result = dbDelete('menus', "id = '$id'");

    if ($result) {
        redirect('add-menu.php', 'success', 'alert-success', 'Menu deleted successfully!');
    } else {
        redirect('add-menu.php', 'error', 'alert-danger', 'Failed to delete menu.');
    }
    exit;
}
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
    exit;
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

// if (isset($_POST['save_fields'])) {
//     $section_id = (int)$_POST['dd'];
//     mysqli_query($conn, "DELETE FROM `fields` WHERE section_id = $section_id");

//     if (isset($_POST['field_title'])) {
//         foreach ($_POST['field_title'] as $key => $title) {
//             $type = validate($_POST['field_type_marker'][$key]);
//             $field_name = validate($title);
//             $json_data = [];

//             if ($type == 'textarea') {
//                 // Fixed: Check if key exists
//                 $content = $_POST['field_content'][$key] ?? '';
//                 $json_data = ["content" => $content];
//             } elseif ($type == 'json') {
//                 // Fixed: Check if key exists
//                 $raw = $_POST['field_json_raw'][$key] ?? '';
//                 $json_data = ["json_raw" => $raw];
//             } elseif ($type == 'gallery') {
//                 $images = $_POST['existing_images'][$key] ?? [];
//                 // Fixed: Correct multi-dimensional file check
//                 if (isset($_FILES['media_files']['name'][$key])) {
//                     $uploadFolder = "uploads/";
//                     foreach ($_FILES['media_files']['tmp_name'][$key] as $f => $tmp_name) {
//                         if ($_FILES['media_files']['error'][$key][$f] == 0) {
//                             $ext = pathinfo($_FILES['media_files']['name'][$key][$f], PATHINFO_EXTENSION);
//                             $filename = "gal_" . time() . "_" . $f . "." . $ext;
//                             if (move_uploaded_file($tmp_name, $uploadFolder . $filename)) {
//                                 $images[] = $filename;
//                             }
//                         }
//                     }
//                 }
//                 $json_data = ["images" => $images];
//             }
//             if ($field_type == 'button') {
//                 $btn_text = $_POST['btn_text'][$key] ?? '';
//                 $btn_link = $_POST['btn_link'][$key] ?? '';
//                 $field_value = json_encode([
//                     "text" => $btn_text,
//                     "link" => $btn_link
//                 ]);
//             }
//             dbInsert('fields', [
//                 'section_id'  => $section_id,
//                 'field_type'  => $type,
//                 'field_name'  => $field_name,
//                 'field_value' => json_encode($json_data),
//                 'is_block' => 1
//             ]);
//         }
//     }
//     redirect("add-field.php?section_id=$section_id", "success", "alert-success", "Fields Saved Successfully!");
// }

if (isset($_POST['save_fields'])) {
    $section_id = (int)$_POST['section_id'];
    mysqli_query($conn, "DELETE FROM `fields` WHERE section_id = $section_id");
    if (isset($_POST['field_title'])) {
        foreach ($_POST['field_title'] as $key => $title) {
            $type = validate($_POST['field_type_marker'][$key]);
            $field_name = validate($title);
            $json_data = [];
            $has_value = false;
            if ($type == 'textarea') {
                $content = $_POST['field_content'][$key] ?? '';
                if (!empty(trim(strip_tags($content)))) {
                    $json_data = ["content" => $content];
                    $has_value = true;
                }
            } elseif ($type == 'json') {
                $raw = $_POST['field_json_raw'][$key] ?? '';
                if (!empty(trim($raw))) {
                    $json_data = ["json_raw" => $raw];
                    $has_value = true;
                }
            } elseif ($type == 'button') {
                $btn_text = $_POST['btn_text'][$key] ?? '';
                $btn_link = $_POST['btn_link'][$key] ?? '';
                if (!empty(trim($btn_text)) || !empty(trim($btn_link))) {
                    $json_data = ["text" => $btn_text, "link" => $btn_link];
                    $has_value = true;
                }
            } elseif ($type == 'gallery') {
                $images = $_POST['existing_images'][$key] ?? [];
                if (!empty($_FILES['media_files']['name'][$key])) {
                    $uploadFolder = "uploads/";
                    foreach ($_FILES['media_files']['tmp_name'][$key] as $f => $tmp_name) {
                        if ($_FILES['media_files']['error'][$key][$f] == 0) {
                            $ext = pathinfo($_FILES['media_files']['name'][$key][$f], PATHINFO_EXTENSION);
                            $filename = "gal_" . time() . "_" . uniqid() . "." . $ext;

                            if (move_uploaded_file($tmp_name, $uploadFolder . $filename)) {
                                $images[] = $filename;
                            }
                        }
                    }
                }
                if (!empty($images)) {
                    $json_data = ["images" => $images];
                    $has_value = true;
                }
            } elseif ($type == 'map_iframe') {
                $place    = $_POST['map_place'][$key] ?? '';
                $lat      = $_POST['map_lat'][$key] ?? '';
                $lng      = $_POST['map_lng'][$key] ?? '';
                $address  = $_POST['map_address'][$key] ?? '';
                $iframe_code = $_POST['field_iframe'][$key] ?? '';
                if (!empty($lat) && !empty($lng)) {
                    $json_data = [
                        "place"     => $place,
                        "latitude"  => $lat,
                        "longitude" => $lng,
                        "address"   => !empty($address) ? $address : null,
                        "iframe_code" => $iframe_code
                    ];
                    $has_value = true;
                }
            }
            if ($has_value && !empty($field_name)) {
                dbInsert('fields', [
                    'section_id'  => $section_id,
                    'field_type'  => $type,
                    'field_name'  => str_replace(" ", "_", $field_name),
                    'field_value' => json_encode($json_data),
                    // 'is_block'    => 1
                ]);
            }
        }
    }
    redirect("add-field.php?section_id=$section_id", 'success', 'alert-success', "Fields Saved Successfully!");
}


// =========== website settings ==========
if (isset($_POST['add_web_info'])) {
    $address = validate($_POST['address'] ?? '');
    $email   = validate($_POST['email'] ?? '');

    if ($address == '' || $email == '') {
        redirect('wesiteSetting.php', 'danger', 'alert-danger', 'Please insert all fields');
    }

    $logo = '';
    if (!empty($_FILES['logo']['name'])) {
        $uploadedFile = handleFileUpload($_FILES['logo'], "assets/images/users/");
        if ($uploadedFile == '') {
            redirect('wesiteSetting.php', 'warning', 'alert-warning', 'Error uploading logo');
        }
        $logo = $uploadedFile;
    }

    $fav_icon = '';
    if (!empty($_FILES['fav_icon']['name'])) {
        $uploadedFav = handleFileUpload($_FILES['fav_icon'], "assets/images/users/");
        if ($uploadedFav == '') {
            redirect('wesiteSetting.php', 'warning', 'alert-warning', 'Error uploading fav_icon');
        }
        $fav_icon = $uploadedFav;
    }

    $websiteData = array(
        'address' => $address,
        'email'   => $email,
        'updated_at'=> date('Y-m-d H:i:s') 

    );

    if ($logo != '') {
        $websiteData['logo'] = $logo;
    }

    if ($fav_icon != '') {
        $websiteData['fav_icon'] = $fav_icon;
    }

    $setArr = array();
    foreach ($websiteData as $key => $value) {
        $setArr[] = "$key = '$value'";
    }
    $setString = implode(", ", $setArr);

    $update = mysqli_query($conn, "UPDATE website_info SET $setString WHERE id = 1");

    if ($update) {
        redirect('wesiteSetting.php', 'success', 'alert-success', 'Website info updated successfully');
    } else {
        redirect('wesiteSetting.php', 'warning', 'alert-warning', 'Something went wrong');
    }

    exit;
}
// =============== profile info =======
if (isset($_POST['update_profile_info'])) {

    $profileData = array(
        'contact_number'       => validate($_POST['contact_number'] ?? ''),
        'contact_number_more'  => validate($_POST['contact_number_more'] ?? ''),
        'ms_team' => validate($_POST['ms_team'] ?? ''),
        'discord' => validate($_POST['discord'] ?? ''),
        'linkedIn' => validate($_POST['linkedIn'] ?? ''),
        'instagram' => validate($_POST['instagram'] ?? ''),
        'facebook' => validate($_POST['facebook'] ?? ''),
        'gitHub' => validate($_POST['gitHub'] ?? ''),
        'twitter' => validate($_POST['twitter'] ?? ''),
        'zoom' => validate($_POST['zoom'] ?? ''),
        'updated_at'=> date('Y-m-d H:i:s') 
    );

    $result = mysqli_query($conn, "SELECT id FROM profile_info LIMIT 1");

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $setArr = array();
        foreach ($profileData as $key => $value) {
            $setArr[] = "$key = '$value'";
        }
        $setString = implode(", ", $setArr);
        $update = mysqli_query($conn, "UPDATE profile_info SET $setString WHERE id = " . $row['id']);
        if ($update) {
            redirect('wesiteSetting.php', 'success', 'alert-success', 'Profile info updated successfully');
        } else {
            redirect('wesiteSetting.php', 'warning', 'alert-warning', 'Something went wrong');
        }
    } else {
        $columns = implode(", ", array_keys($profileData));
        $values  = implode("', '", array_values($profileData));
        $insert = mysqli_query($conn, "INSERT INTO profile_info ($columns) VALUES ('$values')");
        if ($insert) {
            redirect('wesiteSetting.php', 'success', 'alert-success', 'Profile info saved successfully');
        } else {
            redirect('wesiteSetting.php', 'warning', 'alert-warning', 'Something went wrong');
        }
    }

    exit;
}
