<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$conn->query("DELETE FROM core_services WHERE id=$id");
header("Location: manage_core_services.php");
?>
