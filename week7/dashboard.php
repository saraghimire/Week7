<?php 
session_start();

// Check $_SESSION['logged_in'] - Redirect to login if not set
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Check $_COOKIE['theme']. Default to "light mode"
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light mode";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        /* Apply CSS based on theme variable */
        body {
            background-color: <?php echo ($theme == "dark mode") ? "#222" : "#fff"; ?>;
            color: <?php echo ($theme == "dark mode") ? "#fff" : "#000"; ?>;
            font-family: sans-serif;
            padding: 20px;
        }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h1>
    <p>Current Theme: <b><?php echo $theme; ?></b></p>

    <nav>
        <a href="preference.php" style="color: blue;">Change Preferences</a> | 
        <a href="logout.php" style="color: red;">Logout</a>
    </nav>
</body>
</html>