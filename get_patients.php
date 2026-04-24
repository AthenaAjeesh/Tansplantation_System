<?php
include 'db.php';

$result = $conn->query("SELECT * FROM recipient");

$patients = [];

while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

echo json_encode($patients);
?>
