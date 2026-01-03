<?php
session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

if (isset($_POST['theme'])) {
    $selected_theme = $_POST['theme'];
    if ($selected_theme === 'dark' || $selected_theme === 'light') {
        $_SESSION['theme'] = $selected_theme;
    }
}

$bg_color = ($_SESSION['theme'] === 'dark') ? '#222' : '#fff';
$text_color = ($_SESSION['theme'] === 'dark') ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Preferences</title>
</head>
<body style="background-color: <?= $bg_color ?>; color: <?= $text_color ?>; font-family: Arial, sans-serif; padding: 20px;">

<h2>Preferences</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></p>

<form method="POST">
    <label>Select Theme:</label><br><br>
    <input type="radio" name="theme" value="light" <?= ($_SESSION['theme'] === 'light') ? 'checked' : '' ?>> Light<br>
    <input type="radio" name="theme" value="dark" <?= ($_SESSION['theme'] === 'dark') ? 'checked' : '' ?>> Dark<br><br>
    <button type="submit">Save Preference</button>
</form>

<hr>
<a href="dashboard.php">Back to Dashboard</a>
<a href="logout.php" style="margin-left: 20px;">Logout</a>

</body>
</html>
