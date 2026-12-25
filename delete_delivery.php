<?php
include 'index.php';
$id = $_GET['id'];

if ($conn->query("DELETE FROM delivery_persons WHERE id=$id") === TRUE) {
    echo "<script>alert('Delivery Person Deleted Successfully'); 
    window.location='delivery_persons.php';</script>";
} else {
    echo "<p style='color:red;'>Error deleting record: " . $conn->error . "</p>";
}
?>
