    <?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Order</title>
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: #FFF9F4;
    }
    .content {
        margin-left: 250px;
        padding: 20px;
        margin-top: 80px;
    }
    h2 {
        color: #6B5B50;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    table, th, td {
        border: 1px solid #DDD;
    }
    th, td {
        padding: 10px;
        text-align: left;
        vertical-align: top;
    }
    th {
        background: #FFB6B9;
        color: #6B5B50;
    }
    button {
        background: #FFB6B9;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 10px;
    }
    button:hover {
        background: #FF6B6B;
        color: #fff;
    }
</style>
</head>
<body>
<div class="content">
<?php
$id = $_GET['id'];
$order = $conn->query("
    SELECT o.*, c.name as customer_name, c.email, c.phone, c.address
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    WHERE o.id = $id
")->fetch_assoc();

$items = $conn->query("
    SELECT oi.*, p.name as product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $id
");
?>
<h2>Order <?php echo $order['id']; ?></h2>
<p><b>Customer:</b> <?php echo $order['customer_name']; ?> | <?php echo $order['email']; ?> | <?php echo $order['phone']; ?></p>
<p><b>Address:</b> <?php echo $order['address']; ?></p>
<p><b>Order Date:</b> <?php echo $order['order_date']; ?></p>
<p><b>Status:</b> <?php echo $order['status']; ?></p>
<p><b>Payment Mode:</b> <?php echo $order['payment_mode']; ?></p>

<h3>Products</h3>
<table>
<tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th></tr>
<?php
while($item = $items->fetch_assoc()){
    $total = $item['quantity'] * $item['price'];
    echo "<tr>
        <td>{$item['product_name']}</td>
        <td>{$item['quantity']}</td>
        <td>₹{$item['price']}</td>
        <td>₹$total</td>
    </tr>";
}
?>
</table>
<p><b>Total Amount:</b> ₹<?php echo $order['total_amount']; ?></p>
<a href="manage_orders.php"><button>Back to Orders</button></a>
</div>
</body>
</html>
