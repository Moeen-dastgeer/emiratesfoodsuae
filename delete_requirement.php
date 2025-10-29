<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$conn->query("DELETE FROM job_requirements WHERE id=$id");
header("Location: job_requirements.php");
exit;
