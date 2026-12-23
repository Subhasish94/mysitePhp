
<?php
// Make sure $conn is your mysqli connection
global $conn;
// ===================== SELECT =====================
function dbSelect($table, $conditions = '', $columns = '*', $order = '', $limit = '')
{
    global $conn;

    $table = mysqli_real_escape_string($conn, $table);
    $columns = mysqli_real_escape_string($conn, $columns);

    $sql = "SELECT $columns FROM `$table`";
    if (!empty($conditions)) {
        $sql .= " WHERE $conditions";
    }
    if (!empty($order)) {
        $sql .= " ORDER BY $order";
    }
    if (!empty($limit)) {
        $sql .= " LIMIT $limit";
    }

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Select Query Failed: " . mysqli_error($conn));
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// ===================== INSERT =====================
function dbInsert($table, $data)
{
    global $conn;

    $table = mysqli_real_escape_string($conn, $table);
    $columns = implode(", ", array_keys($data));
    $values = implode("', '", array_map(function ($val) use ($conn) {
        return mysqli_real_escape_string($conn, $val);
    }, array_values($data)));

    $sql = "INSERT INTO `$table` ($columns) VALUES ('$values')";
    if (mysqli_query($conn, $sql)) {
        return mysqli_insert_id($conn); // return inserted ID
    } else {
        die("Insert Failed: " . mysqli_error($conn));
    }
}

// ===================== UPDATE =====================
function dbUpdate($table, $data, $conditions)
{
    global $conn;

    if (empty($conditions)) {
        die("Update Error: WHERE condition required.");
    }

    $table = mysqli_real_escape_string($conn, $table);

    $set = [];
    foreach ($data as $column => $value) {
        $column = mysqli_real_escape_string($conn, $column);
        $value  = mysqli_real_escape_string($conn, $value);
        $set[]  = "`$column` = '$value'";
    }

    $setString = implode(", ", $set);

    $sql = "UPDATE `$table` SET $setString WHERE $conditions";

    if (mysqli_query($conn, $sql)) {
        return mysqli_affected_rows($conn);
    } else {
        die("Update Failed: " . mysqli_error($conn));
    }
}


// ===================== DELETE =====================
function dbDelete($table, $conditions)
{
    global $conn;

    $table = mysqli_real_escape_string($conn, $table);
    $sql = "DELETE FROM `$table` WHERE $conditions";
    if (mysqli_query($conn, $sql)) {
        return mysqli_affected_rows($conn);
    } else {
        die("Delete Failed: " . mysqli_error($conn));
    }
}


?>
