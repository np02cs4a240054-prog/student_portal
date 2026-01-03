<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$student_id, $full_name, $password]);
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        echo "Student ID already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Student Registration</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Full Name: <input type="text" name="full_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>

<a href="login.php">Back to Login</a>
</body>
</html>
