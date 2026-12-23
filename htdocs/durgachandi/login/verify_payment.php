<?php
session_start();
include '../db.php';
include 'sidebar.php';
date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != 'superuser') {
    die("Access Denied!");
}

$id = $_GET['id'];
$admin = $_SESSION['user'];
$now = date("Y-m-d H:i:s");

// Get pending record
$sql = "SELECT * FROM pending_collections WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    $donor = $data['donor_name'];
    $address = $data['address'];
    $amount = $data['amount'];
    $receipt = $data['receipt_no'];
    $issued_by = $data['issued_by'];
    $issued_time = $data['issued_time'];

    // Insert into collections table as verified
    $insert = "INSERT INTO collections (donor_name, address, amount, receipt_no, collected_by, issue_date, pay_status, verified_by, verify_time)
               VALUES ('$donor', '$address', '$amount', '$receipt', '$issued_by', '$issued_time', 'Paid', '$admin', '$now')";

    if ($conn->query($insert)) {
        // Delete from pending
        $conn->query("DELETE FROM pending_collections WHERE id=$id");
        header("Location: pending_list.php?message=Payment Verified Successfully");
        exit();
    } else {
        die("Error: " . $conn->error);
    }
} else {
    die("No record found.");
}
