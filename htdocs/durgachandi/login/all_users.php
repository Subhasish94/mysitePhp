<?php
session_start();
include '../db.php';
$pageTitle = "All Members";
include 'head.php';
include 'sidebar.php';
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
$all_member = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<div class="all-members-page">
    <h2 class="all-members-page__title">👥 All member</h2>
    <!-- <table class="all-members-page__table"> -->
    <table id="usersTable" class="display table table-bordered all-members-page__table">
        <thead>
            <tr>
                <th data-priority="1">ID</th>
                <th data-priority="2">Photo</th>
                <th data-priority="3">Name</th>
                <th data-priority="4">Role</th>
                <th data-priority="5">Mobile</th>
                <th data-priority="6">Status</th>
                <th data-priority="7">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($all_member as $member) {
            ?>
                <tr>
                    <td><?= htmlspecialchars($member['id']) ?></td>
                    <td>
                        <?php if (!empty($member['member_photo'])) {
                        ?>
                            <img src="uploads/<?= htmlspecialchars($member['member_photo']) ?>" alt='<?= $member['id'] ?>' style="width: 50px; height: 50px; object-fit: cover;">
                        <?php
                        } ?>
                        <img src="assets/default-user.png" width="50" class="rounded-circle">
                    </td>
                    <td><?= htmlspecialchars($member['username']) ?></td>
                    <td><?= htmlspecialchars($member['role']) ?></td>
                    <td><?= htmlspecialchars($member['mobile_number']) ?></td>
                    <td>
                        <?= ($member['is_block'] == 0) ? '<span class="badge bg-danger">Blocked</span>' : '<span class="badge bg-success">Active</span>'; ?>
                    </td>
                    <td>
                        <?php
                        if (!empty(array_intersect($user_roles, $allowed_roles))) {
                        ?>
                            <a href="edit_member.php?id=<?php echo $member['id']; ?>" class="btn btn--edit">edit</a>
                            <a href="delete_member.php?id=<?php echo $member['id']; ?>" onclick="return confirm('Are you sure you want to delete this member?');" class="btn btn--delete">Delete </a>

                        <?php
                        } else {
                            echo "Not allow";
                        }
                        ?>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
<style>
    #usersTable {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    table.dataTable.nowrap th,
    table.dataTable.nowrap td {
        white-space: nowrap;
    }
    .dataTables_filter{
        margin-bottom: 20px;
    }
    @media screen and (max-width: 767px) {
        .my-custom-pdf-btn,
        .dt-button {
            width: 250px !important;
            text-align: center;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover{
            padding: 5px;
        }
    }
</style>
<?php include 'footer.php'; ?>
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            responsive: true,
            responsive: true,
            info: false,
            searching: true,
            dom: 'lrtpB', // l=per page, r=processing, t=table, p=pagination, B=buttons (শেষে)
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            pageLength: 5,
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: 'Download PDF',
                    className: 'btn btn--edit',
                    exportOptions: {
                        columns: [1, 2, 4, 5]
                    },
                    customize: function(doc) {
                        doc.styles.tableHeader.fillColor = '#8b1e23';
                        doc.styles.tableHeader.color = 'white';
                        var rowCount = doc.content[1].table.body.length;
                        for (var i = 1; i < rowCount; i++) {
                            doc.content[1].table.body[i][0].alignment = 'center';
                            doc.content[1].table.body[i][1].alignment = 'left';
                            doc.content[1].table.body[i][2].alignment = 'left';
                            doc.content[1].table.body[i][3].alignment = 'left';
                        }
                        doc.styles.tableHeader.alignment = 'left';
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    }

                },
                'excelHtml5', 'print'
            ],
            
        });
    });
</script>