<?php include 'auth_check.php'; ?> <!-- This file should handle session_start() -->

<?php
// ❌ Removed duplicate session_start()
// ✅ Now relies on auth_check.php to manage session start and user access check

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Initialize cart session if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ Handle Add to Cart
if (isset($_POST['addtocart'])) {
    $product_id = (int) $_POST['product_id'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    echo "<p style='color:green; text-align:center;'>Product added to cart successfully!</p>";
}

// ✅ Fetch product details
if (isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $category = $product['category'];
    } else {
        echo "<p>Product not found.</p>";
        exit;
    }

    // ✅ Fetch similar products
    $sql_similar = "SELECT * FROM products 
                    WHERE category = '$category' AND id != $product_id 
                    LIMIT 4";
    $similar_result = $conn->query($sql_similar);
} else {
    echo "<p>No product selected.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?></title>

    <style>
        :root {
            --main-color: #f67280;
            --black: #2f4858;
            --gold: #D4AF91;
            --bg-color: #fff5f7;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-color);
            margin: 0;
            padding: 0;
        }

        .back-link {
            margin: 20px 40px 5px 40px;
            display: inline-block;
            color: var(--main-color);
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }

        .back-link:hover {
            color: var(--gold);
        }

        .product-box {
            width: 90%;
            margin: 10px auto 60px auto;
            display: flex;
            gap: 30px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            width: 45%;
        }

        .product-img img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
        }

        .info {
            width: 50%;
        }

        .info h2 {
            font-size: 28px;
            color: var(--black);
            margin-bottom: 10px;
        }

        .price {
            font-size: 22px;
            color: var(--main-color);
            font-weight: bold;
            margin-bottom: 10px;
        }

        button {
            margin-top: 8px;
            background: var(--main-color);
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: var(--gold);
        }

        .heading {
            margin-top: 20px;
            font-size: 20px;
            color: var(--black);
            font-weight: bold;
        }

        .text {
            color: var(--main-color);
            font-size: 16px;
        }

        .similar-section {
            width: 90%;
            margin: 20px auto;
        }

        .similar-section h2 {
            color: var(--black);
            margin-bottom: 15px;
            font-size: 26px;
        }

        .similar-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .similar-item {
            background: #fff;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: .3s;
        }

        .similar-item:hover {
            transform: translateY(-5px);
        }

        .similar-item img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 10px;
        }

        .similar-item h3 {
            color: var(--black);
            font-size: 18px;
            margin-top: 8px;
        }

        .similar-item p {
            color: var(--main-color);
            font-weight: bold;
        }

        header.header {
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        main,
        .product-box,
        .similar-section {
            margin-top: 120px;
        }
    </style>

    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="cake.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
        </header>
    </section>

    <a href="javascript:history.back()" class="back-link">← Back</a>

    <div class="product-box">
        <div class="product-img">
            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        </div>

        <div class="info">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>

            <!-- ✅ Add to Cart Form -->
            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="addtocart">Add to Cart</button>
            </form>

            <p class="heading">Description</p>
            <p class="text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <p class="heading">Product Type</p>
            <p class="text"><?php echo htmlspecialchars($product['category']); ?></p>
        </div>
    </div>

    <div class="similar-section">
        <h2>Similar Products</h2>
        <div class="similar-box">
            <?php
            if (isset($similar_result) && $similar_result->num_rows > 0) {
                while ($row = $similar_result->fetch_assoc()) {
                    echo "
                        <a href='product_details.php?id={$row['id']}' style='text-decoration:none;'>
                            <div class='similar-item'>
                                <img src='uploads/{$row['image']}' alt='{$row['name']}'>
                                <h3>{$row['name']}</h3>
                                <p>₹{$row['price']}</p>
                            </div>
                        </a>";
                }
            } else {
                echo "<p>No similar products found.</p>";
            }
            ?>
        </div>
    </div>
</body>

</html>