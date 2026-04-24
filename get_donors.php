<?php
include 'db.php';

$result = $conn->query("SELECT * FROM donor");

$donors = [];

while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
}

echo json_encode($donors);
?>
