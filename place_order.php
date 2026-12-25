<?php
include 'auth_check.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Database connection
$conn = mysqli_connect("localhost", "root", "", "bakery_db");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Validate logged-in session
$customer_id = $_SESSION['customer_id'] ?? null;
if (!$customer_id) {
    die("<p style='color:red;text-align:center;'>Session expired or not logged in. Please <a href='login.php'>login again</a>.</p>");
}

// Get cart data
$cart = $_SESSION['cart'] ?? [];
$cart_products = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(",", array_map('intval', array_keys($cart)));
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");

    while ($row = mysqli_fetch_assoc($res)) {
        $id = $row['id'];
        $qty = $cart[$id];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
        $cart_products[] = [
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $qty,
            'subtotal' => $subtotal,
            'id' => $id
        ];
    }
}

// Handle order placement
if (isset($_POST['place_order'])) {
    $payment = $_POST['payment_method'] ?? null;

    if (!$payment) {
        die("<p style='text-align:center;color:red;'>Payment method is required.</p>");
    }

    // Payment mode mapping
    $payment_mode = match ($payment) {
        "cod" => "Cash on Delivery",
        "upi" => "UPI",
        "card" => "Card",
        default => "Unknown"
    };

    $status = "Placed";

    // Insert into orders table
    $order_query = "INSERT INTO orders (customer_id, total_amount, payment_mode, status)
                    VALUES ('$customer_id', '$total', '$payment_mode', '$status')";
    if (!mysqli_query($conn, $order_query)) {
        die("Order failed: " . mysqli_error($conn));
    }

    $order_id = mysqli_insert_id($conn);

    // Insert into order_items table and update product stock
    foreach ($cart_products as $p) {
        $pid = $p['id'];
        $qty = $p['quantity'];
        $price = $p['price'];

        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price)
                            VALUES ('$order_id', '$pid', '$qty', '$price')");

        mysqli_query($conn, "UPDATE products SET stock = GREATEST(stock - $qty, 0) WHERE id = $pid");
    }

    // Clear cart
    $_SESSION['cart'] = [];

    // Store success info
    $_SESSION['order_success'] = [
        'order_id' => $order_id,
        'payment' => $payment_mode,
        'items' => $cart_products,
        'total' => $total
    ];

    header("Location: order_success.php");
    exit();
}

if (empty($cart_products)) {
    echo '<p style="text-align:center;">Your cart is empty. <a href="products.php">Go to products</a></p>';
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial;
            background-color: #fff0f5;
            padding: 30px;
        }

        h2,
        h3 {
            color: #f67280;
            text-align: center;
        }

        form {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type=submit] {
            background-color: #f67280;
            color: white;
            font-weight: bold;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type=submit]:hover {
            background-color: #d45b6b;
        }

        .summary {
            background-color: #f9f9f9;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
    </style>
    <meta charset="UTF-8">
    <title>Place Order</title>
    <!-- Add your same styles here -->
</head>

<body>
    <form method="POST">
        <table cellpadding="10">
            <tr>
                <td><label>Payment Method</label></td>
                <td>
                    <select name="payment_method" id="payment_method" required onchange="togglePayment()">
                        <option value="cod">Cash on Delivery</option>
                        <option value="upi">UPI</option>
                        <option value="card">Credit/Debit Card</option>
                    </select>
                </td>
            </tr>
            <tr id="upi_qr_row" style="display:none;">
                <td><label>Scan to Pay (UPI)</label></td>
                <td>
                    <img src="uploads/bhim-upi-qr-code-print.webp" width="200" alt="UPI QR"
                        style="border:1px solid #ccc; border-radius:10px;">
                    <p>Scan this QR using any UPI app.</p>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="summary">
                        <strong>Order Summary:</strong><br />
                        <ul>
                            <?php foreach ($cart_products as $p): ?>
                                <li><?= htmlspecialchars($p['name']) ?> x <?= $p['quantity'] ?> = ₹<?= $p['subtotal'] ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <strong>Total: ₹<?= $total ?></strong>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="place_order" value="Place Order"></td>
            </tr>
        </table>
    </form>

    <script>
        function togglePayment() {
            document.getElementById("upi_qr_row").style.display =
                document.getElementById("payment_method").value === "upi" ? "table-row" : "none";
        }
        togglePayment();
    </script>
</body>

</html>