<?php
session_start();
$pageTitle = "Money Collection";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';
?>
<div class="money-collection-page" id="main">
    <div id="popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
            <button class="popup-btn" onclick="closePopup()">OK</button>
        </div>
    </div>
    <div class="money-collection-page__container">
        <div class="d-flex align-items-center justify-content-between w-100">
            <small><?= date("d/m/Y l") ?></small>
            <small>Collect by: <?= $loggedUser; ?></small>
        </div>
        <hr class="mb-0">
        <h2 class="money-collection-page__title">Money Collection</h2>
        <div class="container">
            <form id="moneyForm" class="money-collection-page__form">
                <label>Donor Name:</label>
                <input type="text" name="donor_name" id="donor_name" required>
                <span id="donor_name_error" style="color: red; display: none;">Donor name already exists!</span>
                <label>Address:</label>
                <textarea name="doner_address" class="add-member-textarea" required></textarea>
                <label>Mobile Number:</label>
                <input type="number" name="mob_mum" class="add-member-textarea">
                <label>Amount (₹):</label>
                <input type="number" name="amount" step="0.01" required>
                <!-- <label>Receipt No:</label>
                <input type="text" value="Auto Generated" class="readonly" readonly> -->
                <label>Payment Status:</label>
                <select name="payment_status" id="payment_status" required>
                    <option value="">Choose Status</option>
                    <option value="due">Pay Later</option>
                    <option value="paid">Pay Now</option>
                </select>
                <div class="p_type" style="display: none;">
                    <label>Payment Type:</label>
                    <select name="payment_type" id="payment_type" required>
                        <option value="">Choose Payment Type</option>
                        <option value="cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="other">other</option>
                    </select>
                </div>
                <label for="coment"><input class="w-auto" type="checkbox" name="" id="coment"> Any coment?</label>
                <textarea name="remarks" class="add-member-textarea coment " style="display: none;"></textarea>
                <input type="submit" name="accept_payment" value="Save Record">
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
    $(document).ready(function() {
        $('#moneyForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'ajax_hendel.php',
                type: 'POST',
                data: $(this).serialize() + '&accept_payment=1',
                dataType: 'json',
                success: function(res) {
                    $("#popup-message").text(res.message);
                    $("#popup").show();
                    if (res.status === 'success') {
                        document.getElementById('popup-message').innerText = res.message;
                        document.getElementById('popup').style.display = 'block';
                        $('#moneyForm')[0].reset();
                        $(".p_type, .coment").hide();

                    } else {
                        document.getElementById('popup-message').innerText = res.message;
                        document.getElementById('popup').style.display = 'block';
                    }
                }
            });
        });
    });

    $(document).ready(function() {
        function updatePaymentType() {
            var status = $('#payment_status').val();
            var $type = $('#payment_type');
            if (status === 'due') {
                $type.val('Pay_Later');
                $type.prop('disabled', true);
                $('.p_type').hide();
            } else if (status === 'paid') {
                $type.val('');
                $type.prop('disabled', false);
                $('.p_type').show();
            } else {
                $type.val('');
                $type.prop('disabled', true);
                $('.p_type').hide();
            }
        }
        $('#payment_status').change(updatePaymentType);
        updatePaymentType();
    });

    $("#coment").change(function() {
        if ($(this).is(':checked')) {
            $(".coment").show();
        } else {
            $(".coment").hide();
            $(".coment").val("");
        }
    })

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }
</script>