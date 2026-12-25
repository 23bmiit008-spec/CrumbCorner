<?php
include 'index.php';

// Fetch unassigned orders
$orders = $conn->query("SELECT id FROM orders WHERE assigned_delivery_person_id IS NULL OR assigned_delivery_person_id = 0");

// Fetch available delivery persons
$persons = $conn->query("SELECT id, name FROM delivery_persons WHERE status='Free'");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $delivery_person_id = $_POST['delivery_person_id'];

    // Generate random 6-digit OTP
    $otp = rand(100000, 999999);

    // Update order with assigned delivery person and OTP
    $sql = "UPDATE orders 
            SET assigned_delivery_person_id='$delivery_person_id',
                delivery_otp='$otp',
                status='Out for Delivery'
            WHERE id='$order_id'";

    if ($conn->query($sql)) {
        // Mark delivery person as Busy
        $conn->query("UPDATE delivery_persons SET status='Busy' WHERE id='$delivery_person_id'");
        echo "<script>alert('🚴 Delivery person assigned successfully! OTP: $otp'); window.location.href='assign_delivery.php';</script>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Delivery - Crumb Corner Admin</title>
<style>
.content {
    margin-left: 250px;
    padding: 20px;
    margin-top: 80px;
}
form {
    background: #FFF1E6;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 450px;
}
h2 {
    color: #6B5B50;
    margin-bottom: 20px;
}
label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
    color: #6B5B50;
}
select, button {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #DDD;
    border-radius: 8px;
}
button {
    background: #FFB6B9;
    color: #6B5B50;
    font-weight: bold;
    cursor: pointer;
    border: none;
}
button:hover {
    background: #FF6B6B;
    color: white;
}
</style>
</head>
<body>
<div class="content">
    <h2>Assign Delivery</h2>
    <form method="POST">
        <label>Order ID</label>
        <select name="order_id" required>
            <option value="">-- Select Order --</option>
            <?php while ($o = $orders->fetch_assoc()): ?>
                <option value="<?= $o['id'] ?>">Order #<?= $o['id'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Delivery Person</label>
        <select name="delivery_person_id" required>
            <option value="">-- Select Delivery Person --</option>
            <?php while ($p = $persons->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Assign Delivery</button>
    </form>
</div>
</body>
</html>
