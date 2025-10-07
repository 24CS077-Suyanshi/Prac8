<?php
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = "";     // leave blank by default
$database = "portal_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// echo "✅ Database Connected Successfully";
?>
