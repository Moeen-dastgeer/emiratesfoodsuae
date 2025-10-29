<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Get image path
$result = $conn->query("SELECT image FROM services WHERE id=$id");
$row = $result->fetch_assoc();
if (file_exists($row['image'])) unlink($row['image']); // delete image file

// Delete DB record
$conn->query("DELETE FROM services WHERE id=$id");
header("Location: s_services.php");
