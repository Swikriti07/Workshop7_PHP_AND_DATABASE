<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = ($theme === 'dark') ? '#000' : '#fff';
$color = ($theme === 'dark') ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<body style="background-color:<?php echo $bg ?>; color:<?php echo $color ?>">

<h2>Welcome to Dashboard</h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

</body>
</html>
