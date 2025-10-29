<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Get CV file path
$res = $conn->query("SELECT cv_file FROM career_applications WHERE id=$id");
$row = $res->fetch_assoc();
if($row['cv_file'] != '' && file_exists($row['cv_file'])){
    unlink($row['cv_file']); // delete the file from server
}

// Delete database record
$conn->query("DELETE FROM career_applications WHERE id=$id");
header("Location: career_applications.php");
exit;
