<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$conn->query("DELETE FROM newsletter WHERE id=$id");
header("Location: newsletter.php");
exit;
