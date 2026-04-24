<?php
include 'db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$donors = $conn->query("SELECT COUNT(*) as count FROM Donor")->fetch_assoc()['count'];
$patients = $conn->query("SELECT COUNT(*) as count FROM Recipient")->fetch_assoc()['count'];
$available = $conn->query("SELECT COUNT(*) as count FROM Donor WHERE status='Available'")->fetch_assoc()['count'];
$matches = $conn->query("SELECT COUNT(*) as count FROM matchtable")->fetch_assoc()['count'];

echo json_encode([
    "donors" => $donors,
    "patients" => $patients,
    "available" => $available,
    "matches" => $matches
]);

$conn->close();
?>
