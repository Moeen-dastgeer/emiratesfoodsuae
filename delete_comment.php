<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Delete the comment
$conn->query("DELETE FROM comments WHERE id=$id");

// Redirect back to comments page
header("Location: comments.php");
exit;
?>
