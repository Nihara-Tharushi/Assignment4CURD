<?php
include 'config.php';

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$birthDate = $_POST['birthDate'];
$email = $_POST['email'];
$city = $_POST['city'];
$courseName = $_POST['courseName'];
$enrolledYear = $_POST['enrolledYear'];
$createdBy = $_POST['createdBy'];

$sql = "INSERT INTO student 
(firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy)
VALUES 
('$firstName', '$lastName', '$birthDate', '$email', '$city', '$courseName', '$enrolledYear', '$createdBy')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>