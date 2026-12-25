<?php
include 'index.php';
$id = $_GET['id'];

// Delete feedback
$conn->query("DELETE FROM feedback WHERE id=$id");
header("Location: manage_feedback.php");
?>
