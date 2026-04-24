<?php
include 'db.php';

$name = $_POST['name'];
$age = $_POST['age'];
$blood = $_POST['blood_group'];
$organ = $_POST['required_organ'];
$urgency = $_POST['urgency'];



$sql = "INSERT INTO Recipient (name, age, blood_group, required_organ, urgency)
VALUES ('$name', '$age', '$blood', '$organ', '$urgency')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../index.php?success=patient");
exit();

} else {
    echo "Error: " . $conn->error;
}
?>
