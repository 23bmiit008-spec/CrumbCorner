<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders</title>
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
    }
    button:hover {
            background: #FF6B6B;
            color: #fff;
     }  
    .baking { background: #FFD966; color: #6B5B50; }
    .in-process { background: #A4C2F4; color: #fff; }
    .dispatched { background: #93C47D; color: #fff; }
</style>
</head>
<body>
<div class="content">
<h2>Manage Orders</h2>
<table>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Order Date</th>
    <th>Status</th>
    <th>Total Amount</th>
    <th>Payment Mode</th>
    <th>Actions</th>
</tr>
<?php
$orders = $conn->query("
    SELECT o.*, c.name as customer_name
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    ORDER BY o.id DESC
");

if($orders->num_rows > 0){
    while($row = $orders->fetch_assoc()){
        $statusClass = strtolower(str_replace(' ', '-', $row['status']));
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['customer_name']}</td>
            <td>{$row['order_date']}</td>
            <td><span class='status {$statusClass}'>{$row['status']}</span></td>
            <td>₹{$row['total_amount']}</td>
            <td>{$row['payment_mode']}</td>
            <td>
                <a href='view_order.php?id={$row['id']}'><button>View</button></a>
                <a href='update_order.php?id={$row['id']}'><button>Edit</button></a>
                <a href='delete_order.php?id={$row['id']}' onclick=\"return confirm('Are you sure?');\"><button>Delete</button></a>
            </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='7'>No orders found</td></tr>";
}
?>
</table>
</div>
</body>
</html>
