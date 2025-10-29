<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];
$conn->query("DELETE FROM service_categories WHERE id=$id");
header("Location: service_categories.php");
