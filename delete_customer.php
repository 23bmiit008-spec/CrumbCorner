<?php
include 'index.php';
$id = $_GET['id'];

// Delete customer orders
$orders = $conn->query("SELECT id FROM orders WHERE customer_id=$id");
while($order = $orders->fetch_assoc()){
    $conn->query("DELETE FROM order_items WHERE order_id=".$order['id']);
}
$conn->query("DELETE FROM orders WHERE customer_id=$id");

// Delete customer
$conn->query("DELETE FROM customers WHERE id=$id");
header("Location: manage_customers.php");
?>
