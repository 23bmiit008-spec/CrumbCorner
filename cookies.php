<?php include 'auth_check.php'; ?>
<?php
session_start();

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// ✅ Initialize cart session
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

// ======== FILTERS ========= //
$sort = $_GET['sort'] ?? '';
$search = $_GET['search'] ?? '';
$cookieType = $_GET['cookie_type'] ?? '';

$sql = "SELECT * FROM products WHERE LOWER(category) = 'cookies'";

// 🔍 Search filter
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " AND name LIKE '%$search%'";
}

// 🍪 Cookie Type Filter (Egg/Eggless)
if (!empty($cookieType)) {
    $cookieType = $conn->real_escape_string($cookieType);
    $sql .= " AND egg_or_less = '$cookieType'";
}

// 🔽 Sorting logic
if ($sort === "high") {
    $sql .= " ORDER BY price DESC";
} elseif ($sort === "low") {
    $sql .= " ORDER BY price ASC";
} else {
    $sql .= " ORDER BY id DESC"; // Featured sorting
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>

    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --main-color: #f67280;
            --black: #2f4858;
            --gold: #D4AF91;
            --bg-color: #fff5f7;
        }

        .page {
            width: 90%;
            margin: 140px auto 50px;
            display: flex;
            gap: 20px;
        }

        /* Sidebar Filter */
        .filter {
            width: 250px;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .filter h2,
        .filter h3 {
            color: var(--black);
            text-align: center;
            margin-bottom: 10px;
        }

        .filter hr {
            margin: 8px 0 15px;
            border: 0;
            height: 1px;
            background: var(--gold);
        }

        .filter label {
            display: block;
            color: var(--main-color);
            margin: 5px 0;
            font-size: 15px;
        }

        .filter input[type="radio"] {
            accent-color: var(--main-color);
            cursor: pointer;
        }

        .filter a {
            color: var(--main-color);
            text-decoration: none;
            display: block;
            margin: 6px 0;
            font-size: 15px;
        }

        .filter a:hover {
            text-decoration: underline;
        }

        /* Product Area */
        .products {
            flex: 1;
        }

        .products h1 {
            color: var(--black);
            text-align: center;
            margin-bottom: 15px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .product {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: 0.3s;
        }

        .product:hover {
            transform: translateY(-5px);
        }

        .product img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            color: var(--black);
            margin-top: 10px;
            transition: 0.3s;
        }

        .product:hover h3 {
            color: var(--main-color);
        }

        .product p {
            color: var(--black);
        }

        .product button {
            margin-top: 8px;
            background: var(--main-color);
            color: #fff;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .product button:hover {
            transform: scale(1.05);
        }
    </style>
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

    <div class="page">

        <!-- FILTER SECTION -->
        <div class="filter">
            <h2>Filteration</h2>
            <hr>

            <!-- COOKIE TYPE FILTER -->
            <form method="GET">
                <h3>Cookie Type</h3>
                <label><input type="radio" name="cookie_type" value="egg" <?= ($cookieType == "egg") ? "checked" : "" ?>
                        onchange="this.form.submit()"> Egg</label>
                <label><input type="radio" name="cookie_type" value="eggless" <?= ($cookieType == "eggless") ? "checked" : "" ?> onchange="this.form.submit()"> Eggless</label>

                <input type="hidden" name="sort" value="<?= $sort ?>">
                <input type="hidden" name="search" value="<?= $search ?>">
            </form>

            <hr>
            <h3>Products</h3>
            <a href="cake.php">Cakes</a>
            <a href="brownie.php">Brownie</a>
            <a href="cookies.php">Cookies</a>
            <a href="hot-beverages.php">Hot Beverages</a>
        </div>

        <div class="products">
            <h1>Cookies</h1>

            <!-- Search Bar -->
            <div style="display:flex; justify-content:center; margin-bottom:15px;">
                <input id="searchCookie" type="text" placeholder="Search cookies..."
                    style="width:300px; padding:8px; border:1px solid var(--main-color); border-radius:6px;">
            </div>

            <!-- Sorting -->
            <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
                <form method="GET">
                    <input type="hidden" name="cookie_type" value="<?= $cookieType ?>">
                    <select name="sort" onchange="this.form.submit()"
                        style="padding:6px; border:1px solid var(--main-color); border-radius:6px; color:var(--black);">
                        <option value="">Featured</option>
                        <option value="high" <?= ($sort == "high") ? "selected" : "" ?>>High to Low</option>
                        <option value="low" <?= ($sort == "low") ? "selected" : "" ?>>Low to High</option>
                    </select>
                </form>
            </div>

            <div class="product-grid" id="cookieList">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        echo "<div class='product'>";
                        echo "<a href='product_details.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit;'>";

                        echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='product'>";
                        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<p><strong>₹" . htmlspecialchars($row['price']) . "</strong></p>";

                        if ($row['stock'] <= 0) {
                            echo "<p class='out-of-stock'>❌ Out of stock</p>";
                        } elseif ($row['stock'] <= 10) {
                            echo "<p class='low-stock'>⚠️ Only " . $row['stock'] . " left!</p>";
                        }

                        echo "</a>";

                        if ($row['stock'] > 0) {
                            echo "<form method='POST'>
                                    <input type='hidden' name='product_id' value='" . $row['id'] . "'>
                                    <button type='submit' name='addtocart'>Add to Cart</button>
                                  </form>";
                        } else {
                            echo "<button disabled style='background:gray;'>Out of Stock</button>";
                        }

                        echo "</div>";
                    }
                } else {
                    echo "<p style='text-align:center;'>No cookies available.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

    <!-- Live Search AJAX -->
    <script>
        document.getElementById('searchCookie').addEventListener('keyup', function () {
            let text = this.value;
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search_cookies.php?search=" + text, true);
            xhr.onload = function () {
                if (this.status === 200) {
                    document.getElementById("cookieList").innerHTML = this.responseText;
                }
            };
            xhr.send();
        });
    </script>

</body>

</html>