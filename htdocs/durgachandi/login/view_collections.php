<?php
session_start();
$_SESSION['allow_edit'] = true;
include '../db.php';
$pageTitle = "All Collection";
include 'head.php';
include 'sidebar.php';
$sql = "SELECT * FROM collections";
$result = mysqli_query($conn, $sql);
$all_member = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<div class="all-members-page">
    <h2 class="all-members-page__title">Collection Details</h2>
    <table id="usersTable" class="display table table-bordered all-members-page__table">
        <thead>
            <tr>
                <th data-priority="10">ID</th>
                <th data-priority="1">Donor Name</th>
                <th data-priority="3">Mobile</th>
                <th data-priority="4">Address</th>
                <th data-priority="5">Amount</th>
                <th data-priority="6">Issued By</th>
                <th data-priority="7">Collected By</th>
                <th data-priority="8">Issue Date</th>
                <th data-priority="9">Payment Type</th>
                <th data-priority="2">Payment Status</th>
                <th data-priority="11">Verified Time</th>
                <th data-priority="12">remarks</th>
                <th data-priority="13">action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($all_member) > 0) {
                foreach ($all_member as $member) {
            ?> <tr>
                        <td><?= htmlspecialchars($member['id']) ?></td>
                        <td><?= htmlspecialchars($member['donor_name']) ?></td>
                        <td><?= htmlspecialchars($member['mob_mum']) ?></td>
                        <td><?= htmlspecialchars($member['doner_address']) ?></td>
                        <td><?= htmlspecialchars($member['amount']) ?></td>
                        <td><?= htmlspecialchars($member['issu_by']) ?></td>
                        <td> <?= empty($member['collected_by']) ? '___' : htmlspecialchars($member['collected_by']) ?> </td>
                        <td>
                            <small>
                                <?php
                                if ($member['issue_date'] === '0000-00-00 00:00:00' || empty($member['issue_date'])) {
                                    echo '___';
                                } else {
                                    echo date('d M Y, h:i A', strtotime($member['issue_date']));
                                }
                                ?>
                            </small>
                        </td>
                        <td><?= htmlspecialchars($member['pay_type']) ?></td>
                        <td><?= ($member['payment_status'] == "due") ? '<span class="badge bg-danger">pending</span>' : '<span class="badge bg-success">Paid</span>';  ?></td>
                        <td>
                            <small>
                                <?php
                                if ($member['verify_time'] === '0000-00-00 00:00:00' || empty($member['verify_time'])) {
                                    echo '___';
                                } else {
                                    echo date('d M Y, h:i A', strtotime($member['verify_time']));
                                }
                                ?>
                            </small>
                        </td>
                        <td><?= ($member['remarks'] == "0") ? '___' : htmlspecialchars($member['remarks']) ?></td>
                        <td>
                            <?php
                            if (!empty(array_intersect($user_roles, $allowed_roles))) {
                            ?>
                                <a href="edit_money_collect.php?id=<?php echo $member['id']; ?>" onclick="return checkPassword(event);" class="btn btn-sm btn--edit">edit</a>
                            <?php
                            } else {
                                echo "Not allow";
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="12">No data fount</td>
                </tr>

            <?php
            }
            ?>
        </tbody>
        <tfoot style="background-color: #8b1e23; color: white; position:relative; height:80px">
            <tr>
                <th class="border-0"></th>
                <th class="border-0" style="width: 100%; position: absolute; left: 0; "><span id="total_summary_cell"></span></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
                <th class="border-0"></th>
            </tr>
        </tfoot>
    </table>
</div>
<style>
    #usersTable {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    .all-members-page__table thead th {
        font-weight: normal !important;
    }

    table.dataTable.nowrap th,
    table.dataTable.nowrap td {
        white-space: nowrap;
    }

    .dataTables_filter {
        margin-bottom: 20px;
    }

    @media screen and (max-width: 767px) {

        .my-custom-pdf-btn,
        .dt-button {
            width: 250px !important;
            text-align: center;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            padding: 5px;
        }
    }
</style>
<?php include 'footer.php'; ?>
<script>
    function checkPassword(event) {
        let num1 = Math.floor(Math.random() * 5) + 1;
        let num2 = Math.floor(Math.random() * 5) + 1;
        let operators = ['+', '-', '*', '/'];
        let operator = operators[Math.floor(Math.random() * operators.length)];
        let correctAnswer;
        switch (operator) {
            case '+':
                correctAnswer = num1 + num2;
                break;
            case '-':
                correctAnswer = num1 - num2;
                break;
            case '*':
                correctAnswer = num1 * num2;
                break;
            case '/':
                // ensure clean division
                correctAnswer = num1;
                num1 = num1 * num2;
                break;
        }
        let userInput = prompt(
            "Solve This " + num1 + " " + operator + " " + num2 + " = ?",
            ""
        );
        if (userInput === null || userInput === "") {
            event.preventDefault();
            return false;
        }
        if (Number(userInput) === correctAnswer) {
            // alert("Thanks");
            return true;
        } else {
            alert("Try Again");
            event.preventDefault();
            return false;
        }
    }
    $(document).ready(function() {
        // let username ="" ;
        $('#usersTable').DataTable({
            responsive: true,
            pageLength: 25,
            info: false,
            searching: true,
            dom: 'Bfrtip',
            buttons: [{
                extend: 'pdfHtml5',
                text: 'Download PDF',
                footer: true,
                className: 'btn btn--edit',
                orientation: 'landscape',
                exportOptions: {
                    columns: [1, 6, 10, 8, 4, 9]
                },
                customize: function(doc) {
                    doc.styles.tableHeader = {
                        fillColor: '#8b1e23',
                        color: 'white',
                        bold: true,
                        alignment: 'left'
                    };
                    doc['watermark'] = {
                        text: "<?php echo $loggedUser ?>",
                        color: '#8b1e23',
                        opacity: 0.07,
                        bold: true,
                        italics: false
                    };
                    doc.styles.tableHeader = {
                        fillColor: '#8b1e23',
                        color: 'white',
                        bold: true
                    };
                    var rowCount = doc.content[1].table.body.length;
                    var footerRow = doc.content[1].table.body[rowCount - 1];
                    footerRow.forEach(function(cell) {
                        cell.fillColor = '#8b1e23';
                        cell.color = 'white';
                        cell.bold = true;
                        cell.fontSize = 10;
                    });
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length).fill('*');
                }
            }, 'excelHtml5', 'print'],
            footerCallback: function(row, data, start, end, display) {
                var api = this.api();
                var intVal = i => typeof i === 'string' ? i.replace(/<.*?>/g, '').replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;

                var paid = 0,
                    pending = 0;
                api.rows({
                    search: 'applied'
                }).every(function() {
                    var d = this.data();
                    var amt = intVal(d[4]);
                    if (String(d[9]).toLowerCase().includes('pending')) {
                        pending += amt;
                    } else {
                        paid += amt;
                    }
                });
                var total = paid + pending;
                var browserContent = `
                                <div style="text-align: left; line-height: 1.4;">
                                    <p style="margin: 0;">Total Collect: ${paid.toLocaleString()}</p>
                                    <p style="margin: 0;">pending: ${pending.toLocaleString()}</p>
                                    <p style="margin: 0; font-weight: bold; border-top: 1px solid #fff;">Total: ${total.toLocaleString()}</p>
                                </div>
                            `;
                var pdfText = "Paid: " + paid.toLocaleString() + "  \npending: " + pending.toLocaleString() + "\nTotal: " + total.toLocaleString();
                var column1 = $(api.column(1).footer());
                column1.html(browserContent);
                api.column(2).footer().innerText = pdfText;
                $(api.column(2).footer()).html("");
            }
        });
    });
</script>