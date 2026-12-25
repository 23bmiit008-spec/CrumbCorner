<?php include 'index.php'; 
$id = $_GET['id'];
$customer = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();

$orders = $conn->query("
    SELECT orders.*, SUM(order_items.quantity * order_items.price) as total
    FROM orders
    LEFT JOIN order_items ON orders.id = order_items.order_id
    WHERE orders.customer_id = $id
    GROUP BY orders.id
");
?>

<div class="content">
<h2>Customer: <?php echo $customer['name']; ?></h2>
<p><b>Email:</b> <?php echo $customer['email']; ?></p>
<p><b>Phone:</b> <?php echo $customer['phone']; ?></p>
<p><b>Address:</b> <?php echo $customer['address']; ?></p>

<h3>Orders</h3>
<?php if($orders->num_rows>0){ ?>
<table>
<tr><th>Order ID</th><th>Date</th><th>Status</th><th>Total Amount</th><th>Actions</th></tr>
<?php
while($order = $orders->fetch_assoc()){
    echo "<tr>
    <td>{$order['id']}</td>
    <td>{$order['order_date']}</td>
    <td>{$order['status']}</td>
    <td>₹{$order['total']}</td>
    <td>
        <a href='view_order.php?id={$order['id']}'><button>View</button></a>
        <a href='update_order.php?id={$order['id']}'><button>Update</button></a>
    </td>
    </tr>";
}
?>
</table>
<?php } else{ echo "<p>No orders found.</p>"; } ?>

<a href="manage_customers.php"><button>Back</button></a>
</div>
