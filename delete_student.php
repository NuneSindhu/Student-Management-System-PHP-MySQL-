<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "student_management");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {

    $id = intval($_GET['id']); // safety

    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: view_students.php");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }

} else {
    echo "No ID received";
}

$conn->close();
?>
