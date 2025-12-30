<?php 
session_start();
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    // Check if student exists
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $user = $stmt->fetch();

    if ($user) {
        // Use password_verify to check hashed password
        if (password_verify($password, $user['password'])) {
            // Start PHP session
            $_SESSION['logged_in'] = true;
            $_SESSION['student_name'] = $user['name'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid Password.";
        }
    } else {
        echo "Student ID not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Login</h2>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>