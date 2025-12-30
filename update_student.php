<?php
$conn = new mysqli("localhost", "root", "", "student_management");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];

$sql = "UPDATE students SET name='$name', email='$email', course='$course', mobile='$mobile', gender='$gender' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Student updated successfully. <a href='view_students.php'>View Students</a>";
} else {
    echo "Error updating record: " . $conn->error;
}
$conn->close();
?>
