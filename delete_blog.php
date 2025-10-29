<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Delete blog image file if exists
$result = $conn->query("SELECT image FROM blogs WHERE id=$id");
$row = $result->fetch_assoc();
if($row && file_exists($row['image'])){
    unlink($row['image']);
}

$conn->query("DELETE FROM blogs WHERE id=$id");
header("Location: blogs_read.php");
exit;
