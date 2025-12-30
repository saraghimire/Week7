<?php 
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $value = $_POST['theme_choice'];
    // Set cookie for 30 days
    setcookie('theme', $value, time() + (86400 * 30), "/");
    // Refresh to apply cookie immediately
    header("Location: preference.php");
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light mode";
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-color: <?php echo ($theme == "dark mode") ? "#222" : "#fff"; ?>;
            color: <?php echo ($theme == "dark mode") ? "#fff" : "#000"; ?>;
        }
    </style>
</head>
<body>
    <h2>User Preferences</h2>
    <form method="POST">
        <label>Choose Theme:</label>
        <select name="theme_choice">
            <option value="light mode" <?php if($theme == "light mode") echo "selected"; ?>>Light Mode</option>
            <option value="dark mode" <?php if($theme == "dark mode") echo "selected"; ?>>Dark Mode</option>
        </select>
        <button type="submit">Save Preference</button>
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>