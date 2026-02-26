<?php
include 'config.php';

$id = $_POST['studentID'];

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$birthDate = $_POST['birthDate'];
$email = $_POST['email'];
$city = $_POST['city'];
$courseName = $_POST['courseName'];
$enrolledYear = $_POST['enrolledYear'];
$createdBy = $_POST['createdBy'];

$sql = "UPDATE student SET 
firstName='$firstName',
lastName='$lastName',
birthDate='$birthDate',
email='$email',
city='$city',
courseName='$courseName',
enrolledYear='$enrolledYear',
createdBy='$createdBy'
WHERE studentID=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error updating record: " . $conn->error;
}
?>