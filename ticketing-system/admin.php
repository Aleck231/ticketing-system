<?php
session_start();

if ($_SESSION['role'] != 'admin') {
    echo "Access denied!";
    exit;
}

$conn = new mysqli("localhost", "root", "", "ticketing_system");

$result = $conn->query("SELECT * FROM tickets");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<h2>All Tickets</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Category</th>
    <th>Priority</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['message'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><?= $row['priority'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
