<?php include 'auth_check.php'; ?>

<?php
$data = $_SESSION['order_success'] ?? null;

if (!$data) {
    die("No order data to show!");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Success</title>

    <style>
        :root {
            --main-color: #f67280;
            --gold: #D4AF91;
            --bg-color: #fff5f7;
            --text-dark: #2f4858;
            --danger: #e63946;
        }

        body {
            font-family: Poppins, Arial, sans-serif;
            background: var(--bg-color);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .success-box {
            width: 420px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            border-top: 6px solid var(--main-color);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: var(--main-color);
            margin-bottom: 5px;
            font-size: 26px;
        }

        h3 {
            text-align: center;
            color: var(--gold);
            font-size: 18px;
            margin-bottom: 20px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }

        li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            color: var(--text-dark);
            font-size: 15px;
        }

        p {
            color: var(--text-dark);
            margin: 6px 0;
            font-size: 15px;
        }

        /* BUTTON AREA */
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            background: var(--main-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            transition: 0.3s ease;
            text-decoration: none;
            display: block;
        }

        .btn:hover {
            background: var(--text-dark);
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #9e1e27;
        }
    </style>

    <script>
        function confirmCancel() {
            return confirm("⚠️ Money will NOT be refunded!\n\nAre you sure you want to cancel this order?");
        }
    </script>

</head>

<body>

    <div class="success-box">

        <h2>🎉 Order Successful!</h2>
        <h3>🧾 Bill Summary</h3>

        <p><strong>Order ID:</strong> <?= $data['order_id'] ?></p>
        <p><strong>Payment:</strong> <?= $data['payment'] ?></p>

        <ul>
            <?php foreach ($data['items'] as $p): ?>
                <li><?= htmlspecialchars($p['name']) ?> × <?= $p['quantity'] ?> = ₹<?= $p['subtotal'] ?></li>
            <?php endforeach; ?>
        </ul>

        <p><strong>Total Amount:</strong> ₹<?= $data['total'] ?></p>
        <p>📍 Please collect your order from the store.</p>

        <div class="btn-group">
            <a href="home.php" class="btn">🏪 Continue Shopping</a>
            <a href="feedback.php" class="btn">📝 Give Feedback</a>

            <!-- Cancel Order Button -->
            <form action="cancel.php" method="POST" onsubmit="return confirmCancel();">
                <input type="hidden" name="order_id" value="<?= $data['order_id'] ?>">
                <button type="submit" class="btn btn-danger" style="width:100%;">❌ Cancel Order</button>
            </form>
        </div>

    </div>

</body>
</html>
