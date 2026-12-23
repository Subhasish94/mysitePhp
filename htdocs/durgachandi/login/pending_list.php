<?php
session_start();
$pageTitle = "Update Collection";
include '../db.php';
date_default_timezone_set("Asia/Kolkata");
include 'head.php';
include 'sidebar.php';
$sql = "SELECT member_id, MAX(id) AS id, MAX(member_name) AS member_name, COUNT(*) AS total_entries FROM update_payment GROUP BY member_id ";
$query = mysqli_query($conn, $sql);
if ($query && mysqli_num_rows($query) > 0) {
    $all_entries = mysqli_fetch_all($query, MYSQLI_ASSOC);
} else {
    $all_entries = [];
}
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM `update_payment` WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=deleted");
        exit();
    }
}
?>
<div id="main">
    <h2 class="pending-title">📋 Update Payments Status</h2>
    <table class="table table-bordered all-members-page__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Member Id</th>
                <th>Updated By</th>
                <th>Number Of Update</th>
                <th>More Data</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM update_payment ORDER BY member_id, id";
            $query = mysqli_query($conn, $sql);
            $all_entries = $query ? mysqli_fetch_all($query, MYSQLI_ASSOC) : [];
            $members = [];
            $ids = [];
            foreach ($all_entries as $entry) {
                $members[$entry['member_id']][] = $entry['member_name'];
                $ids[$entry['member_id']][] = $entry['id'];
            }
            ?>
            <?php foreach ($members as $member_id => $names) : ?>
                <tr>
                    <td><?= htmlspecialchars(implode(', ', $ids[$member_id])) ?></td>
                    <td><?= htmlspecialchars($member_id) ?></td>
                    <td><?= htmlspecialchars(implode(', ', $names)) ?></td>
                    <td><?= count($names) ?>/3 updates</td>
                    <td>
                        <button class="btn btn--edit show-details-btn" data-update-id="<?= htmlspecialchars($member_id) ?>">View</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
<div id="customModal" class="custom-modal" style="display:none;">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5>Member Details</h5>
            <span id="modalClose">&times;</span>
        </div>
        <div class="custom-modal-body" id="modalBody" style="background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <div id="each-box">
            </div>
        </div>
    </div>
</div>

<style>
    .custom-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-modal-content {
        background: #fff;
        padding: 20px;
        border-radius: 5px;
        width: 400px;
        max-width: 90%;
    }

    .custom-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .custom-modal-body p {
        margin: 5px 0;
    }

    #modalClose {
        cursor: pointer;
        font-size: 20px;
    }
</style>
<script>
    $(document).ready(function() {
        $('.show-details-btn').on('click', function() {
            let update_id = $(this).data('update-id');
            $.ajax({
                url: 'ajax_hendel.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'get_update_details',
                    update_id: update_id
                },
                success: function(res) {
                    if (res.status === 'success') {
                        let html = '';                        
                        res.data.forEach((d, index) => {
                            let donorStatus = (d.payment_status === 'paid') ? 'bg-success' : 'bg-danger';
                            let id = d.details.id;
                            html += `
                                <div style="border-bottom:1px solid #ddd;margin-bottom:10px;">
                                    <p>Update :<strong>#${index + 1}</strong></p>
                                    <p>Time: ${d.details.time}</p>
                                    <p>Donor: ${d.donor_name}</p>
                                    <p>Donor num: ${d.details.mob_mum}</p>
                                    <span class="${donorStatus} text-white p-1">Status: ${d.payment_status}</span>
                                    <h6>Amount: ₹${d.details.amount} by: ${d.details.payment_type} </h6>
                                    <p>Updated By: ${d.details.updated_by}</p>
                                    <a class="btn btn--edit show-details-btn" href="?delete_id=${id}" onclick="return confirm('Do you want to delete ${id} id?')">Delete</a>
                                </div>
                            `;
                        });

                        $('#each-box').html(html);
                        $('#customModal').fadeIn();
                    }
                }

            });

        });

        $('#modalClose').click(function() {
            $('#customModal').fadeOut();
        });

        $(window).click(function(e) {
            if ($(e.target).is('#customModal')) {
                $('#customModal').fadeOut();
            }
        });
    });
</script>