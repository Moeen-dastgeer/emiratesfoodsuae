<?php
$servername = "localhost";
$username = "root";   // apne server ka username
$password = "";       // agar password hai to likhen
$dbname = "emirates"; // apni DB ka naam likhen

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>
