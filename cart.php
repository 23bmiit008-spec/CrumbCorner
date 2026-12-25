
<?php include 'auth_check.php'; ?>

<?php


// Database connection
$conn = mysqli_connect("localhost", "root", "", "bakery_db");
if (!$conn)
    die("Database Connection Failed: " . mysqli_connect_error());

// Simulated login
$_SESSION['customer_id'] = $_SESSION['customer_id'] ?? 1;

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];
    $quantity = max(1, (int) $_POST['quantity']);
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;
}

// Change quantity
if (isset($_POST['change_qty'])) {
    $pid = (int) $_POST['product_id'];
    $change = (int) $_POST['change_qty'];
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid] = max(1, $_SESSION['cart'][$pid] + $change);
    }
}

// Remove item
if (isset($_POST['remove_item'])) {
    unset($_SESSION['cart'][(int) $_POST['remove_item']]);
}

// Fetch cart items
$cart_products = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Cart</title>
    <style>
        body {
            font-family: Arial;
            background: #fff5f7;
            color: #2f4858;
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #f67280;
            text-align: center;
            margin-bottom: 30px;
        }

        .cart-container {
            max-width: 500px;
            margin: auto;
        }

        .cart-item {
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .item-details {
            flex: 1;
            margin-left: 10px;
        }

        .item-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .qty-btn {
            padding: 5px 10px;
            background: #f67280;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .qty-btn:hover {
            background: #D4AF91;
            color: #2f4858;
        }

        .subtotal {
            font-weight: bold;
        }

        .remove-btn {
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #f67280;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .total {
            text-align: center;
            font-size: 18px;
            margin-top: 20px;
        }

        .checkout-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #f67280;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .checkout-btn:hover {
            background: #D4AF91;
            color: #2f4858;
        }
    </style>
    <link rel="stylesheet" href="navbar.css" />
    <link rel="stylesheet" href="registerdesign.css" />
    <link rel="stylesheet" href="product.css">
</head>

<body>
    <!-- Navbar -->
    <section>
        <header class="header">
            <a href="home.html" class="logo">
                <img src="images/logo2.png" alt="Logo">
            </a>
            <nav class="navbar">
                <a href="home.php#home">Home</a>
                <a href="home.php#categories">Categories</a>
                <a href="home.php#new-arrivals">New Arrivals</a>
                <a href="home.php#review">Review</a>
                <a href="home.php#about">About</a>
                <a href="home.php#contact">Contact</a>
            </nav>

            <div class="icons">
                <div class="cart-icon">
                    <a href="cart.php" style="color:white; text-decoration:none;">🛒</a>
                </div>
                <div class="menu-icon"><i class="fa-solid fa-bars"></i></div>
            </div>
            <div class="logout-icon">
                <a href="logout.php" style="
          background-color: white;
          color: var(--main-color);
          padding: 8px 15px;
          border-radius: 20px;
          font-size: 1rem;
          margin-left: 1rem;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 8px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
            </div>
        </header>
    </section>
    <h1>🛒 Your Cart</h1>

    <div class="cart-container">
        <?php if (!empty($cart_products)): ?>
            <?php foreach ($cart_products as $p): ?>
                <div class="cart-item">
                    <!-- ✅ FIXED: Correct image path -->
                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                        class="item-image">

                    <div class="item-details">
                        <div class="item-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="quantity-controls">
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="change_qty" value="-1">
                                <button class="qty-btn">−</button>
                            </form>
                            <span><?= $p['quantity'] ?></span>
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="change_qty" value="1">
                                <button class="qty-btn">+</button>
                            </form>
                        </div>
                        <div class="subtotal">Total: ₹<?= $p['subtotal'] ?></div>
                    </div>
                    <form method="post">
                        <button class="remove-btn" type="submit" name="remove_item" value="<?= $p['id'] ?>">✖</button>
                    </form>
                </div>
            <?php endforeach; ?>
            <div class="total"><b>Total: ₹<?= $total ?></b></div>
            <form method="post" action="place_order.php">
                <button class="checkout-btn" type="submit">Proceed to Order ➡️</button>
            </form>
        <?php else: ?>
            <p style="text-align:center;">Your cart is empty 🛒</p>
        <?php endif; ?>
    </div>
</body>

</html>