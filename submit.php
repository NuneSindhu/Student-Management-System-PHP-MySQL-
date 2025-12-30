<?php

$conn = new mysqli("localhost", "root", "", "student_management");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$course = $_POST['course'];
$gender = $_POST['gender'];

$sql = "INSERT INTO students (name, email, mobile, course, gender) VALUES ('$name', '$email', '$mobile', '$course', '$gender')";

if ($conn->query($sql) === TRUE) {
    echo "New student added successfully. <a href='view_students.php'>View Students</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>


