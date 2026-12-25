<?php
include 'index.php'; // DB connection

// Get order ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("<h3 style='color:red;'>Order ID is missing or invalid!</h3>");
}

// Fetch order and customer name
$sql = "
    SELECT o.id, o.customer_id, o.status, o.total_amount, o.payment_mode, c.name AS customer_name
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    WHERE o.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("<h3 style='color:red;'>No order found with ID $id.</h3>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $status = $_POST['status'] ?? 'Pending';
    $total_amount = $_POST['total_amount'] ?? 0;
    $payment_mode = $_POST['payment_mode'] ?? 'Cash';

    $updateStmt = $conn->prepare("UPDATE orders SET status=?, total_amount=?, payment_mode=? WHERE id=?");
    $updateStmt->bind_param("sdsi", $status, $total_amount, $payment_mode, $id);

    if ($updateStmt->execute()) {
        echo "<script>alert('Order updated successfully!'); window.location='manage_orders.php';</script>";
        exit;
    } else {
        echo "<h3 style='color:red;'>Error updating order: " . $updateStmt->error . "</h3>";
    }

    $updateStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order</title>
</head>
<body>
<div class="content">
    <h2>Edit Order</h2>
    <form method="POST">
        <label>Customer Name:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($order['customer_name']); ?>" disabled><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="Pending" <?php echo ($order['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="Processing" <?php echo ($order['status'] === 'Processing') ? 'selected' : ''; ?>>Processing</option>
            <option value="Completed" <?php echo ($order['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
        </select><br><br>

        <label>Total Amount:</label><br>
        <input type="number" step="0.01" name="total_amount" value="<?php echo htmlspecialchars($order['total_amount']); ?>" required><br><br>

        <label>Payment Mode:</label><br>
        <select name="payment_mode">
            <option value="Cash" <?php echo ($order['payment_mode'] === 'Cash') ? 'selected' : ''; ?>>Cash</option>
            <option value="Card" <?php echo ($order['payment_mode'] === 'Card') ? 'selected' : ''; ?>>Card</option>
            <option value="UPI" <?php echo ($order['payment_mode'] === 'UPI') ? 'selected' : ''; ?>>UPI</option>
        </select><br><br>

        <button type="submit" name="update">Update Order</button>
    </form>
</div>
</body>
</html>
