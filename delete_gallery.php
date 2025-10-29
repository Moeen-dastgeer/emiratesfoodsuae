<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Delete image file if exists
$result = $conn->query("SELECT image FROM gallery WHERE id=$id");
$row = $result->fetch_assoc();
if($row && file_exists($row['image'])){
    unlink($row['image']);
}

$conn->query("DELETE FROM gallery WHERE id=$id");
header("Location: gallery.php");
exit;
