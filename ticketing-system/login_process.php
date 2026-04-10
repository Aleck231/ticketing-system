<?php
session_start();

$conn = new mysqli("localhost", "root", "", "ticketing_system");

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: user_dashboard.php");
    }
} else {
    echo "Invalid login!";
}
?>