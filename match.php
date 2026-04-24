<?php
include 'db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("DELETE FROM matchtable");

$sql = "INSERT INTO matchtable (donor_id, recipient_id)
        SELECT d.donor_id, r.recipient_id
        FROM Donor d
        JOIN Recipient r
        ON d.blood_group = r.blood_group
        AND d.organ = r.required_organ";

$conn->query($sql);

header("Location: /transplant/index.php?success=match");
exit();
?>
