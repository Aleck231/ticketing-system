<?php
session_start();

$conn = new mysqli("localhost", "root", "", "ticketing_system");

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM tickets WHERE user_id='$user_id'");
?>

<h2>My Tickets</h2>
<link rel="stylesheet" href="css/user.css">

<a href="index.php">Submit Ticket</a><br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Category</th>
    <th>Priority</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= $row['message'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><?= $row['priority'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>