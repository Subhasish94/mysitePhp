<?php
/*
require '../config/function.php';

if (!isset($_GET['table']) || empty($_GET['table'])) {
    die("Table not specified!");
}

$table = mysqli_real_escape_string($conn, $_GET['table']);

$sql = "SELECT * FROM `$table` LIMIT 100"; // limit 100 rows for safety
$result = mysqli_query($conn, $sql);

if ($result):
    echo "<h2>Data from table: $table</h2>";
    echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse; width:100%;'>";
    // Header
    echo "<tr>";
    while ($field = mysqli_fetch_field($result)) {
        echo "<th>{$field->name}</th>";
    }
    echo "</tr>";

    // Rows
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($row as $col) {
            echo "<td>" . htmlspecialchars($col) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
else:
    echo "No data found in $table.";
endif;

mysqli_close($conn);
*/
?>

<!-- ===================================== -->


<?php
require '../config/function.php';

if (!isset($_GET['table']) || empty($_GET['table'])) {
    die("Table not specified!");
}

$table = mysqli_real_escape_string($conn, $_GET['table']);
$dbname = DB_DATABASE;

// -----------------------------
// 1. Total rows
// -----------------------------
$sql_rows = "SELECT COUNT(*) AS total_rows FROM `$table`";
$result_rows = mysqli_query($conn, $sql_rows);
$total_rows = mysqli_fetch_assoc($result_rows)['total_rows'];

// -----------------------------
// 2. Table storage info
// -----------------------------
$sql_size = "SELECT ROUND(data_length / 1024 / 1024, 4) AS Data_MB,
                    ROUND(index_length / 1024 / 1024, 4) AS Index_MB,
                    ROUND((data_length + index_length) / 1024 / 1024, 4) AS Total_MB
                    FROM information_schema.TABLES
                    WHERE table_schema = '$dbname' AND table_name = '$table'";

$result_size = mysqli_query($conn, $sql_size);
$size = mysqli_fetch_assoc($result_size);

// print_r ($size);

// -----------------------------
// 3. Foreign key relationships
// -----------------------------
$sql_fk = "SELECT 
                COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = '$dbname' 
                AND TABLE_NAME='$table' 
                AND REFERENCED_TABLE_NAME IS NOT NULL";

$result_fk = mysqli_query($conn, $sql_fk);
$foreign_keys = [];
while ($row = mysqli_fetch_assoc($result_fk)) {
    $foreign_keys[] = $row;
}

// -----------------------------
// 4. Table data
// -----------------------------
$sql_data = "SELECT * FROM `$table`";
$result_data = mysqli_query($conn, $sql_data);
$rows = mysqli_fetch_all($result_data, MYSQLI_ASSOC);

// -----------------------------
// 5. Display info
// -----------------------------
echo "<h2>Table: $table</h2>";
echo "<p><strong>Total Rows:</strong> $total_rows</p>";
echo "<p><strong>Storage (MB):</strong> Data: {$size['Data_MB']} MB | Index: {$size['Index_MB']} MB | Total: {$size['Total_MB']} MB</p>";

// Foreign keys
echo "<h3>Foreign Key Relationships:</h3>";
if (!empty($foreign_keys)) {
    echo "<ol>";
    foreach ($foreign_keys as $fk) {
        echo "<li>Column <strong>{$fk['COLUMN_NAME']}</strong> references <strong>{$fk['REFERENCED_TABLE_NAME']}({$fk['REFERENCED_COLUMN_NAME']})</strong></li>";
    }
    echo "</ol>";
} else {
    echo "<p style = color:red;>No foreign key relationships.</p>";
}

// Table data
echo "<h3>Table Data:</h3>";
echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse; width:100%; margin-top:10px;'>";
if (!empty($rows)) {

    // Header
    echo "<tr>";
    foreach (array_keys($rows[0]) as $colName) {
        echo "<th>{$colName}</th>";
    }
    echo "</tr>";

    // Rows
    foreach ($rows as $row) {
        echo "<tr>";
        foreach ($row as $col) {
            echo "<td>" . htmlspecialchars($col) . "</td>";
        }
        echo "</tr>";
    }
} else {
?>
    <tfoot>
        <tr style="text-align: center;">
            <td>No data found in <?php echo $table; ?></td>
        </tr>
    </tfoot>

<?php
}
echo "</table>";

mysqli_close($conn);
?>