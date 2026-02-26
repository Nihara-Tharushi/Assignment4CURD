<?php
include 'config.php';

$result = $conn->query("SELECT * FROM student");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student List</h2>

<a href="add.php">Add New Student</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>City</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['studentID']; ?></td>
        <td><?php echo $row['firstName'] . " " . $row['lastName']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['city']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['studentID']; ?>">Edit</a>
            <a href="delete.php?id=<?php echo $row['studentID']; ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>