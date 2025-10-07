<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Latest Events</title>
  <style>
    body { font-family: Arial; background-color: #eef2f3; }
    h1 { text-align: center; color: #333; }
    table { width: 70%; margin: 50px auto; border-collapse: collapse; background: white; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background-color: #4CAF50; color: white; }
  </style>
</head>
<body>
<h1>📅 Latest 5 Events</h1>

<?php
include 'db_connect.php';

$sql = "SELECT * FROM events ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<table>";
  echo "<tr><th>ID</th><th>Title</th><th>Description</th><th>Date</th></tr>";

  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['description']."</td>";
    echo "<td>".$row['date']."</td>";
    echo "</tr>";
  }

  echo "</table>";
} else {
  echo "<p style='text-align:center;'>No events found.</p>";
}

$conn->close();
?>
</body>
</html>
