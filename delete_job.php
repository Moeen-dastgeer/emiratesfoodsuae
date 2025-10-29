<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

$conn->query("DELETE FROM job_openings WHERE id=$id");
header("Location: job_openings.php");
exit;
