<?php
session_start();
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
$loggedUser = htmlspecialchars($_SESSION['user']);
// =============== accept payment ================
if (isset($_POST['accept_payment'])) {
    $donor_name     = mysqli_real_escape_string($conn, trim($_POST['donor_name']));
    $mob_mum        = !empty($_POST['mob_mum']) ? mysqli_real_escape_string($conn, trim($_POST['mob_mum'])) : null;
    $doner_address  = mysqli_real_escape_string($conn, trim($_POST['doner_address']));
    $amount         = floatval($_POST['amount']);
    $issu_by        = mysqli_real_escape_string($conn, $loggedUser);
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);
    $remarks        = mysqli_real_escape_string($conn, $_POST['remarks']);
    $payment_type   = "Pay_Later";
    $collected_by   = null;
    $verify_time    = null;

    if ($payment_status === "paid") {
        $payment_type = !empty($_POST['payment_type']) ? mysqli_real_escape_string($conn, $_POST['payment_type']) : "Pay_Later";
        $collected_by = $loggedUser;
        $verify_time  = date('Y-m-d H:i:s');
    }

    // --- Server-side duplicate check ---
    $check_sql = "SELECT id FROM collections WHERE LOWER(donor_name) = LOWER('$donor_name') AND mob_mum = '$mob_mum' LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'This donor with the same mobile number already exists!']);
        exit;
    }

    // --- Insert new record ---
    $sql = "INSERT INTO collections
            (donor_name, mob_mum, doner_address, amount, issu_by, collected_by, issue_date, pay_type, payment_status, remarks, verify_time)
            VALUES
            ('$donor_name','$mob_mum','$doner_address','$amount','$issu_by','$collected_by',NOW(),'$payment_type','$payment_status','$remarks','$verify_time')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Record inserted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}
// =============== pending More Data show  ================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (isset($_POST['action']) && $_POST['action'] === 'get_update_details') {
    $update_id = (int)$_POST['update_id'];
    $sql = "SELECT id, up_data FROM update_payment WHERE member_id = $update_id";
    $res = mysqli_query($conn, $sql);
    $result_array = [];

    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $data = json_decode($row['up_data'], true);
            $data['details']['id'] = $row['id']; // id JSON-এ যোগ
            $result_array[] = $data;
        }
        echo json_encode(['status' => 'success', 'data' => $result_array]);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

}
