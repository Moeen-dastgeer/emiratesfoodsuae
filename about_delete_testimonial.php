<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$conn->query("DELETE FROM testimonials WHERE id=$id");
header("Location: about_testimonials.php");
?>