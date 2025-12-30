<?php 
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    // Implement password hashing
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    try {
        // Use Prepared statements to add student
        $sql = "INSERT INTO students (student_id, name, password) VALUES (:sid, :name, :pass)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':sid' => $student_id,
            ':name' => $name,
            ':pass' => $hashed_password
        ]);

        // Redirect to login page after success
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        echo "Registration Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Register Student</h2>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>