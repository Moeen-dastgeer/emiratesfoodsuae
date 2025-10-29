<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$conn->query("DELETE FROM stats WHERE id=$id");
header("Location: stats.php");
exit;
