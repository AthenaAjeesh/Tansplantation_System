<?php
include 'db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT d.name AS donor_name, r.name AS patient_name, d.organ, r.urgency
        FROM matchtable m
        JOIN donor d ON m.donor_id = d.donor_id
        JOIN recipient r ON m.recipient_id = r.recipient_id";

$result = $conn->query($sql);

$matches = [];

while ($row = $result->fetch_assoc()) {
    $matches[] = $row;
}

echo json_encode($matches);

$conn->close();
?>
