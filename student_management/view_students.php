<?php include 'db_connection.php'; ?>

<html>
<head>
    <title>Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student List</h2>

<a href="add_student.php">Add Student</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Phone</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a></td>
    <td><a href="delete_student.php?id=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>

</table>

</body>
</html>