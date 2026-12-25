<?php
include 'index.php';

if (!isset($_GET['id'])) {
    echo "Order ID is missing.";
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM orders WHERE id=$id";
if ($conn->query($sql)) {
    echo "<script>alert('Order deleted successfully!'); window.location='manage_orders.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
