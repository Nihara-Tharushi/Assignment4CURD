<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM student WHERE studentID = $id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form action="update.php" method="POST">

<input type="hidden" name="studentID" value="<?php echo $row['studentID']; ?>">

First Name:<br>
<input type="text" name="firstName" value="<?php echo $row['firstName']; ?>" required><br><br>

Last Name:<br>
<input type="text" name="lastName" value="<?php echo $row['lastName']; ?>" required><br><br>

Birth Date:<br>
<input type="text" name="birthDate" value="<?php echo $row['birthDate']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

City:<br>
<input type="text" name="city" value="<?php echo $row['city']; ?>"><br><br>

Course Name:<br>
<input type="text" name="courseName" value="<?php echo $row['courseName']; ?>"><br><br>

Enrolled Year:<br>
<input type="text" name="enrolledYear" value="<?php echo $row['enrolledYear']; ?>"><br><br>

Created By:<br>
<input type="text" name="createdBy" value="<?php echo $row['createdBy']; ?>" required><br><br>

<button type="submit">Update Student</button>

</form>

</body>
</html>