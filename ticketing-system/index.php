<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirects them to the login page immediately
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>

</head>
<body>
<h2>Submit Ticket</h2>
<link rel="stylesheet" href="css/style.css">

<form method="POST" action="submit.php">

    <label>Account / Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Subject:</label><br>
    <input type="text" name="subject" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" required></textarea><br><br>

    <button type="submit">Submit</button>

</form>

<br>
<a href="admin.php">Go to Admin Dashboard</a>

</body>
</html>