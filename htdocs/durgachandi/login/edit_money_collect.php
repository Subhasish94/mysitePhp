<?php
session_start();
$pageTitle = "Update Collection";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';
$id = (int)$_GET['id'];
$member_id = $id;
$sql = "SELECT COUNT(*) AS total_entries FROM update_payment WHERE member_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $member_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
$fetch_sql = "SELECT * FROM collections WHERE id = $id";
$result = mysqli_query($conn, $fetch_sql);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    die("Record not found!");
}
if (isset($_POST['update_payment'])) {
    $donor_name     = mysqli_real_escape_string($conn, trim($_POST['donor_name']));
    $mob_mum        = !empty($_POST['mob_mum']) ? mysqli_real_escape_string($conn, trim($_POST['mob_mum'])) : null;
    $doner_address  = mysqli_real_escape_string($conn, trim($_POST['doner_address']));
    $amount         = floatval($_POST['amount']);
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);
    $remarks        = !empty($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : null;
    $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type'] ?? $data['pay_type']);
    $collected_by = ($data['collected_by'] === null) ? "NULL" : "'" . mysqli_real_escape_string($conn, $data['collected_by']) . "'";
    $verify_time  = ($data['verify_time'] === null) ? "NULL" : "'" . mysqli_real_escape_string($conn, $data['verify_time']) . "'";
    if ($payment_status === "paid" && $data['payment_status'] !== "paid") {
        $payment_type = !empty($_POST['payment_type']) ? mysqli_real_escape_string($conn, $_POST['payment_type']) : "Pay_Later";
        $collected_by = "'" . mysqli_real_escape_string($conn, $loggedUser) . "'";
        $verify_time  = "'" . date('Y-m-d H:i:s') . "'";
    }
    $update_query = "UPDATE collections SET 
            donor_name     = '$donor_name', 
            mob_mum        = " . ($mob_mum ? "'$mob_mum'" : "NULL") . ", 
            doner_address  = '$doner_address', 
            amount         = '$amount', 
            payment_status = '$payment_status', 
            pay_type       = '$payment_type', 
            remarks        = " . ($remarks ? "'$remarks'" : "NULL") . ", 
            collected_by   = $collected_by, 
            verify_time    = $verify_time 
            WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        if ($row['total_entries'] < 3) {
            if (mysqli_affected_rows($conn) > 0) {
                $doner_dtl = 'details';
                $data_array = [
                    "donor_name"     => !empty($_POST['donor_name']) ? mysqli_real_escape_string($conn, trim($_POST['donor_name'])) : $data['donor_name'],
                    'payment_status' => $payment_status,
                    "details" => [
                        "doner_address"  => !empty($_POST['doner_address']) ? mysqli_real_escape_string($conn, trim($_POST['doner_address'])) : $data['doner_address'],
                        "mob_mum"        => !empty($_POST['mob_mum']) ? mysqli_real_escape_string($conn, trim($_POST['mob_mum'])) : $data['mob_mum'],
                        "amount"         => !empty($_POST['amount']) ? floatval($_POST['amount']) : $data['amount'],
                        "payment_type"   => !empty($_POST['payment_type']) ? mysqli_real_escape_string($conn, $_POST['payment_type']) : $data['pay_type'],
                        "remarks"        => !empty($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : $data['remarks'],
                        "updated_by"     => $loggedUser,
                        "time"           => date('Y-m-d H:i:s')
                    ]
                ];
                $json_data = json_encode($data_array, JSON_UNESCAPED_UNICODE);
                $json_escaped = mysqli_real_escape_string($conn, $json_data);
                mysqli_query($conn, "INSERT INTO update_payment (member_name,member_id, up_data) VALUES ('$loggedUser', '$id,','$json_escaped')");
                $_SESSION['message'] = "Record updated successfully!";
            } else {
                $_SESSION['message'] = "Nothing to update.";
            }
        } else {
            $_SESSION['message'] = "Max limit cross";
        }
        header("Location: edit_money_collect.php?id=$id");
        exit;
    }
}
$message = $_SESSION['message'] ?? "";
unset($_SESSION['message']);
?>
<div class="money-collection-page" id="main">
    <div id="popup" class="popup" style="display: <?= $message ? 'block' : 'none' ?>;">
        <div class="popup-content">
            <p id="popup-message"><?= htmlspecialchars($message) ?></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>

    <div class="money-collection-page__container">
        <?= ($row['total_entries'] > 0) ? 'You have done ' . $row['total_entries'] . '/3 entries.' : '' ?>
        <div class="d-flex align-items-center justify-content-between w-100">
            <small><?= date("d/m/Y l") ?></small>
            <small>Collect by: <?= $loggedUser; ?></small>
        </div>
        <hr class="mb-0">
        <h2 class="money-collection-page__title">Update Collection</h2>
        <div class="container">
            <form method="POST" class="money-collection-page__form">
                <input type="hidden" name="id" value="<?= $id ?>">

                <label>Donor Name:</label>
                <input type="text" name="donor_name" value="<?= htmlspecialchars($data['donor_name']) ?>" required>

                <label>Address:</label>
                <textarea name="doner_address" class="add-member-textarea" required><?= htmlspecialchars($data['doner_address']) ?></textarea>

                <label>Mobile Number:</label>
                <input type="number" name="mob_mum" value="<?= htmlspecialchars($data['mob_mum']) ?>">

                <label>Amount (₹):</label>
                <input type="number" name="amount" step="0.01" required value="<?= htmlspecialchars($data['amount']) ?>">

                <label>Payment Status:</label>
                <select name="payment_status" id="payment_status" required>
                    <option value="">Choose Status</option>
                    <option value="due" <?= $data['payment_status'] === 'due' ? 'selected' : '' ?>>Pay Later</option>
                    <option value="paid" <?= $data['payment_status'] === 'paid' ? 'selected' : '' ?>>Pay Now</option>
                </select>

                <div class="p_type" style="display: none;">
                    <label>Payment Type:</label>
                    <select name="payment_type" id="payment_type">
                        <option value="">Choose Payment Type</option>
                        <option value="cash" <?= ($data['pay_type'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                        <option value="UPI" <?= ($data['pay_type'] == 'UPI') ? 'selected' : '' ?>>UPI</option>
                        <option value="other" <?= ($data['pay_type'] == 'other') ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <label for="coment_check">
                    <input class="w-auto" type="checkbox" id="coment_check" <?= !empty($data['remarks']) ? 'checked' : '' ?> onclick="toggleremarks()"> Any remarks?
                </label>
                <textarea name="remarks" id="remarks_box" class="add-member-textarea" style="display: <?= !empty($data['remarks']) ? 'block' : 'none' ?>;"><?= htmlspecialchars($data['remarks'] ?? '') ?></textarea>

                <input type="submit" name="update_payment" value="update Record">
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
<style>
    .add-member-container {
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .add-member-input,
    .add-member-textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        resize: none;
    }
</style>

<script>
    // Toggle remarks Box
    function toggleremarks() {
        var checkBox = document.getElementById("coment_check");
        var textBox = document.getElementById("remarks_box");
        textBox.style.display = checkBox.checked ? "block" : "none";
        if (!checkBox.checked) textBox.value = "";
    }

    // Toggle Payment Type based on Status
    $(document).ready(function() {
        function updatePaymentType() {
            var status = $('#payment_status').val();
            if (status === 'paid') {
                $('.p_type').show();
                $('#payment_type').prop('required', true);
            } else {
                $('.p_type').hide();
                $('#payment_type').prop('required', false);
            }
        }
        $('#payment_status').change(updatePaymentType);
        updatePaymentType(); // Run on load
    });

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }
</script>