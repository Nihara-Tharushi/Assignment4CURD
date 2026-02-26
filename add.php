<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add New Student</h2>

<form action="insert.php" method="POST">

First Name: <br>
<input type="text" name="firstName" required><br><br>

Last Name: <br>
<input type="text" name="lastName" required><br><br>

Birth Date: <br>
<input type="text" name="birthDate"><br><br>

Email: <br>
<input type="email" name="email"><br><br>

City: <br>
<input type="text" name="city"><br><br>

Course Name: <br>
<input type="text" name="courseName"><br><br>

Enrolled Year: <br>
<input type="text" name="enrolledYear"><br><br>

Created By: <br>
<input type="text" name="createdBy" required><br><br>

<button type="submit">Save Student</button>

</form>

</body>
</html>