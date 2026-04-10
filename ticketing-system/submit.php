<?php
session_start();

// 1. THE FIX: Check if the user is actually logged in!
if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to submit a ticket. <br><br> <a href='login.php'>Click here to Login</a>");
}

$conn = new mysqli("localhost", "root", "", "ticketing_system");

// Check connection just in case
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// 2. AI Processing (Secured against Command Injection)
$escaped_message = escapeshellarg($message);
$command = "python ai_model.py " . $escaped_message;
$output = trim(shell_exec($command));

if (strpos($output, "|") !== false) {
    list($category, $priority) = explode("|", $output);
} else {
    $category = "General";
    $priority = "Low";
}

// 3. Database Save (Secured against SQL Injection)
$stmt = $conn->prepare("INSERT INTO tickets (user_id, email, subject, message, category, priority) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssss", $user_id, $email, $subject, $message, $category, $priority);

if ($stmt->execute()) {
    echo "Ticket submitted successfully! <br><br> <a href='user_dashboard.php'>Go to My Dashboard</a>";
} else {
    echo "Database Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>