<!DOCTYPE html>
<html>
<head>
  <title>Add Event</title>
  <style>
    body { font-family: Arial; background-color: #f5f5f5; }
    form { background: #fff; width: 400px; margin: 100px auto; padding: 20px; border-radius: 10px; }
    input, textarea { width: 100%; margin: 5px 0; padding: 8px; }
    button { background-color: #4CAF50; color: white; padding: 10px; border: none; width: 100%; }
  </style>
</head>
<body>
<form method="POST" action="">
  <h2>Add Event</h2>
  <input type="text" name="title" placeholder="Event Title" required><br>
  <textarea name="description" placeholder="Event Description" required></textarea><br>
  <input type="date" name="date" required><br>
  <button type="submit" name="submit">Save Event</button>
</form>

<?php
include 'db_connect.php';

if (isset($_POST['submit'])) {
  $title = $_POST['title'];
  $desc = $_POST['description'];
  $date = $_POST['date'];

  $sql = "INSERT INTO events (title, description, date) VALUES ('$title', '$desc', '$date')";
  if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green; text-align:center;'>✅ Event Added Successfully!</p>";
  } else {
    echo "<p style='color:red; text-align:center;'>❌ Error: " . $conn->error . "</p>";
  }
}
?>
</body>
</html>
