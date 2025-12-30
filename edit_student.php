<?php
$conn = new mysqli("localhost", "root", "", "student_management");
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit Student</h2>
<form action="update_student.php" method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
    Mobile: <input type="text" name="mobile" value="<?php echo $row['mobile']; ?>" required><br><br>
    Course:
    <select name="course">
        <option>Data Science</option>
        <option>Data Analyst</option>
        <option>Java full stack</option>
    </select><br><br>
    Gender: 
    <input type="radio" name="gender" value="male"> Male
    <input type="radio" name="gender" value="female"> Female
    <input type="radio" name="gender" value="other"> Other<br><br>
    <input type="submit" value="Update Student">
</form>
