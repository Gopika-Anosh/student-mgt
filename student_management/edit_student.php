<?php include 'db_connection.php'; ?>

<?php
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));
?>

<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $data['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>
    Course: <input type="text" name="course" value="<?php echo $data['course']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $data['phone']; ?>"><br><br>
    <button name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE students SET
        name='$name',
        email='$email',
        course='$course',
        phone='$phone'
        WHERE id=$id");

    header("Location: view_students.php");
}
?>

</body>
</html>