<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bakery_db");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = $_POST["order_id"];

    // Delete order from database
    $deleteOrder = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $deleteOrder->bind_param("i", $order_id);

    if ($deleteOrder->execute()) {

        // Clear order session
        unset($_SESSION['order_success']);

        echo "<script>
                alert('Your order has been cancelled successfully! (Money will not be refunded)');
                window.location='home.php';
              </script>";
        exit;
    } else {
        echo "Error cancelling order.";
    }
}
?>
