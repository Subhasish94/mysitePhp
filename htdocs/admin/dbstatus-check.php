<?php
require '../config/function.php'; // Database connection
$dbname = DB_DATABASE;

if ($MYDBSTATUS):
    // -------- SERVER INFO --------
    $mysql_version = mysqli_get_server_info($conn);
    $host_info = mysqli_get_host_info($conn);
    $php_version = phpversion();

    // Database charset and collation
    $sql_charset = "SELECT DEFAULT_CHARACTER_SET_NAME AS charset, DEFAULT_COLLATION_NAME AS collation 
                    FROM information_schema.SCHEMATA 
                    WHERE schema_name = '$dbname'";
    $res_charset = mysqli_query($conn, $sql_charset);
    $db_charset = mysqli_fetch_assoc($res_charset);

    // -------- TABLE DETAILS --------
    $sql_tables = "SELECT 
                        table_name AS `Table`,
                        engine,
                        table_rows,
                        ROUND(avg_row_length / 1024 / 1024, 4) AS Avg_Row_MB,
                        ROUND(max_data_length / 1024 / 1024, 4) AS Max_Data_MB,
                        ROUND(data_length / 1024 / 1024, 4) AS Data_MB,
                        ROUND(index_length / 1024 / 1024, 4) AS Index_MB,
                        ROUND(IFNULL(data_free,0) / 1024 / 1024, 4) AS Overhead_MB,
                        ROUND((data_length + index_length) / 1024 / 1024, 4) AS Effective_MB,
                        ROUND((data_length + index_length + IFNULL(data_free,0)) / 1024 / 1024, 4) AS Total_MB,
                        auto_increment AS Next_Autoindex,
                        table_collation AS Collation,
                        create_time AS Creation,
                        update_time AS Last_Update,
                        check_time AS Last_Check,
                        table_comment
                    FROM information_schema.TABLES
                    WHERE table_schema = '$dbname'
                    ORDER BY (data_length + index_length) DESC";

    $result_tables = mysqli_query($conn, $sql_tables);
    $tables = $result_tables ? mysqli_fetch_all($result_tables, MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Database Dashboard - Dark Theme</title>
    <style>
        /* Custom CSS Variables */
        :root {
            --primary: #00ffff;
            --primary-dark: #00cccc;
            --dark-bg: #1a1a1a;
            --dark-card: #2d2d2d;
            --dark-border: #444;
            --text-light: #fff;
            --text-muted: #888;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
        }

        body {
            background: var(--dark-bg);
            color: var(--text-light) !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
            padding: 20px;
        }

        h2 {
            color: var(--primary);
            animation: fadeIn 1s ease;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .card {
            padding: 20px;
            border-radius: 10px;
            background: var(--dark-card);
            box-shadow: 0 4px 8px rgba(0,0,0,0.5);
            min-width: 250px;
            animation: fadeInUp 1s ease;
            border: 1px solid var(--dark-border);
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: var(--dark-card);
            color: var(--text-light);
            animation: fadeIn 1s ease;
            border: 1px solid var(--dark-border);
        }

        th, td {
            padding: 8px 10px;
            border: 1px solid var(--dark-border);
            text-align: center;
        }

        th {
            background: var(--primary-dark);
            color: var(--text-light);
        }

        tr:hover {
            background: #003333;
            transition: 0.3s;
        }

        tr.total {
            font-weight: bold;
            background: #222;
        }

        .highlight {
            background: #005555 !important;
        }

        .btn-cyan {
            background-color: var(--dark-card);
            transition: all 0.5s;
            color: var(--primary-dark) !important;
            border: 1px solid var(--dark-border);
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-cyan:hover {
            border-color: var(--primary-dark);
        }

        @keyframes fadeIn { 0% { opacity:0; } 100% { opacity:1; } }
        @keyframes fadeInUp { 0% { opacity:0; transform: translateY(20px); } 100% { opacity:1; transform: translateY(0); } }

        form { margin:0; }
    </style>
</head>
<body>

    <h2>Database Dashboard</h2>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h3>Server Info</h3>
            <p><strong>MySQL Version:</strong> <?= $mysql_version ?></p>
            <p><strong>Host Info:</strong> <?= $host_info ?></p>
            <p><strong>PHP Version:</strong> <?= $php_version ?></p>
        </div>

        <div class="card">
            <h3>Database Info</h3>
            <p><strong>Name:</strong> <?= $dbname ?></p>
            <p><strong>Charset:</strong> <?= $db_charset['charset'] ?></p>
            <p><strong>Collation:</strong> <?= $db_charset['collation'] ?></p>
        </div>
    </div>

    <!-- Table Summary -->
    <h3>Table Summary (MB)</h3>
    <table>
        <thead>
            <tr>
                <th>Table</th><th>Rows</th><th>Avg Row (MB)</th><th>Max Data (MB)</th>
                <th>Data (MB)</th><th>Index (MB)</th><th>Overhead (MB)</th><th>Effective (MB)</th>
                <th>Total (MB)</th><th>Engine</th><th>Collation</th><th>Next Autoindex</th>
                <th>Created</th><th>Last Update</th><th>Last Check</th><th>Comment</th><th>View</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $totalData = $totalIndex = $totalOverhead = $totalEffective = $totalTotal = 0;
            foreach ($tables as $t):
                $highlight = ($t['Data_MB'] > 10) ? "highlight" : "";
                $totalData += $t['Data_MB'];
                $totalIndex += $t['Index_MB'];
                $totalOverhead += $t['Overhead_MB'];
                $totalEffective += $t['Effective_MB'];
                $totalTotal += $t['Total_MB'];
            ?>
            <tr class="<?= $highlight ?>">
                <td><?= $t['Table'] ?></td>
                <td><?= $t['table_rows'] ?></td>
                <td><?= $t['Avg_Row_MB'] ?></td>
                <td><?= $t['Max_Data_MB'] ?></td>
                <td><?= $t['Data_MB'] ?></td>
                <td><?= $t['Index_MB'] ?></td>
                <td><?= $t['Overhead_MB'] ?></td>
                <td><?= $t['Effective_MB'] ?></td>
                <td><?= $t['Total_MB'] ?></td>
                <td><?= $t['engine'] ?></td>
                <td><?= $t['Collation'] ?></td>
                <td><?= $t['Next_Autoindex'] ?></td>
                <td><?= $t['Creation'] ?></td>
                <td><?= $t['Last_Update'] ?></td>
                <td><?= $t['Last_Check'] ?></td>
                <td><?= $t['table_comment'] ?></td>
                <td>
                    <form method="GET" action="view_table.php">
                        <button type="submit" class="btn-cyan" name="table" value="<?= $t['Table'] ?>">View</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>

            <!-- Totals Row -->
            <tr class="total">
                <td colspan="4">Total</td>
                <td><?= $totalData ?></td>
                <td><?= $totalIndex ?></td>
                <td><?= $totalOverhead ?></td>
                <td><?= $totalEffective ?></td>
                <td><?= $totalTotal ?></td>
                <td colspan="8"></td>
            </tr>
        </tbody>
    </table>

</body>
</html>

<?php
mysqli_close($conn);
endif;
?>
