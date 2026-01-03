<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

$bg_color = ($_SESSION['theme'] === 'dark') ? '#222' : '#fff';
$text_color = ($_SESSION['theme'] === 'dark') ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $bg_color ?>; color: <?= $text_color ?>; font-family: Arial, sans-serif; padding: 20px;">

<h2>Dashboard</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></p>

<ul>
    <li><a href="dashboard.php" style="color: <?= $text_color ?>;">Dashboard</a></li>
    <li><a href="preference.php" style="color: <?= $text_color ?>;">Preferences</a></li>
    <li><a href="logout.php" style="color: <?= $text_color ?>;">Logout</a></li>
</ul>

</body>
</html>
