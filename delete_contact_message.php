<?php
$conn = new mysqli("localhost", "root", "", "emirates");
$id = $_GET['id'];

// Delete the message
$conn->query("DELETE FROM contact_messages WHERE id=$id");

// Redirect back to messages page
header("Location: contact_messages.php");
exit;
?>
