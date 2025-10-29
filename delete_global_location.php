<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$conn->query("DELETE FROM global_locations WHERE id='$id'");
header("Location: manage_global_locations.php");
exit;
?>
