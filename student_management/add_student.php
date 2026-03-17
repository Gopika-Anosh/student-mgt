<?php include 'db_connection.php'; ?>

<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Course: <input type="text" name="course"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    <button name="submit">Submit</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "INSERT INTO students(name,email,course,phone)
    VALUES('$name','$email','$course','$phone')");

    echo "Student Added";
}
?>

<br>
<a href="view_students.php">View Students</a>

</body>
</html>