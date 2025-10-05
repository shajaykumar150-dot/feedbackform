<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "feedbackdb";

$conn = new mysqli($servername, $username, $password, $dbname);

$result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Feedback Records</title>
  <style>
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>
  <h2>Feedback Records</h2>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['message'] ?></td>
        <td><?= $row['created_at'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
