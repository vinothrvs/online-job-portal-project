<?php
include 'db_connect.php';
header('Content-Type: text/plain');
$qry = $conn->query("SELECT * FROM vacancy ORDER BY id DESC");
if ($qry === false) {
    echo "Error: " . $conn->error;
} else {
    while ($row = $qry->fetch_assoc()) {
        print_r($row);
    }
}
?>