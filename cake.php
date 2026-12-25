
<?php include 'auth_check.php'; ?>

<?php
session_start();

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// ✅ Initialize cart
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

    echo "<p style='color:green; text-align:center; margin-top:100px;'>Product added to cart successfully!</p>";
}

// ---------- FILTERS ----------
$sort = $_GET['sort'] ?? '';
$search = $_GET['search'] ?? '';
$cakeType = $_GET['cakeType'] ?? '';
$quantities = $_GET['qty'] ?? [];

// Debug: print what filters are received
// (You can comment these out later)
error_log("Search = " . print_r($search, true));
error_log("CakeType = " . print_r($cakeType, true));
error_log("Quantities = " . print_r($quantities, true));

$sql = "SELECT * FROM products WHERE LOWER(category) = 'cakes'";

// Search filter
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " AND name LIKE '%$search%'";
}

// Cake type (egg / eggless)
if (!empty($cakeType)) {
    $ct = $conn->real_escape_string($cakeType);
    $sql .= " AND egg_or_less = '$ct'";
}

// Quantity / weight filter
if (!empty($quantities) && is_array($quantities)) {
    // sanitize each quantity value
    $safeQty = array_map(function ($q) use ($conn) {
        return $conn->real_escape_string(trim($q));
    }, $quantities);

    // Debug: print sanitized qty
    error_log("SafeQty = " . print_r($safeQty, true));

    // Build SQL IN clause
    $qtyList = "'" . implode("','", $safeQty) . "'";
    $sql .= " AND weight IN ($qtyList)";
}

// Sorting
if ($sort === "high") {
    $sql .= " ORDER BY price DESC";
} elseif ($sort === "low") {
    $sql .= " ORDER BY price ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

// Debug: print final SQL
error_log("Final SQL = " . $sql);

$result = $conn->query($sql);
if (!$result) {
    // Debug: print error if query fails
    error_log("SQL Error: " . $conn->error);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cakes</title>

    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="cake.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --main-color: #f67280;
            --black: #2f4858;
            --gold: #D4AF91;
            --bg-color: #fff5f7;
        }

        /* Layout */
        .page {
            width: 90%;
            margin: 140px auto 50px;
            display: flex;
            gap: 20px;
        }

        /* Filter Section */
        .filter {
            width: 250px;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .filter h2 {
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

        .filter h3 {
            color: var(--black);
            margin-top: 10px;
        }

        .filter label {
            display: block;
            color: var(--main-color);
            margin: 5px 0;
            font-size: 15px;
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

        /* Product Grid */
        .products {
            flex: 1;
        }

        .products h1 {
            color: var(--black);
            margin-bottom: 15px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .product {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: 0.3s;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product:hover {
            transform: translateY(-5px);
        }

        .product img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            color: var(--black);
            margin-top: 10px;
            transition: color 0.3s;
        }

        .product h3.hovered {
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
        }

        .low-stock {
            color: red;
            font-weight: bold;
            font-size: 14px;
            margin-top: 5px;
        }

        .out-of-stock {
            color: gray;
            font-weight: bold;
            font-size: 14px;
            margin-top: 5px;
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
                <div class="cart-icon"><a href="cart.php" style="color:white;">🛒</a></div>
            </div>

            <div class="logout-icon">
                <a href="logout.php"
                    style="background:white; color:var(--main-color); padding:7px 15px; border-radius:20px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </header>
    </section>

    <!-- Page Layout -->
    <div class="page">

        <!-- Filter Sidebar -->
        <form method="GET">
            <aside class="filter">
                <h2>Filters</h2>
                <hr>

                <h3>Cake Type</h3>
                <label><input type="radio" name="cakeType" value="egg" <?= ($cakeType == 'egg') ? 'checked' : ''; ?>>
                    Egg</label>
                <label><input type="radio" name="cakeType" value="eggless" <?= ($cakeType == 'eggless') ? 'checked' : ''; ?>> Eggless</label>

                <h3>Quantity</h3>
                <label><input type="checkbox" name="qty[]" value="2 kg" <?= (in_array('2 kg', $quantities)) ? 'checked' : ''; ?>> 2 Kg</label>
                <label><input type="checkbox" name="qty[]" value="1 kg" <?= (in_array('1 kg', $quantities)) ? 'checked' : ''; ?>> 1 Kg</label>
                <label><input type="checkbox" name="qty[]" value="500g" <?= (in_array('500g', $quantities)) ? 'checked' : ''; ?>> 500 Gram</label>

                <hr>

                <h3>Products</h3>
                <a href="cake.php">Cakes</a>
                <a href="brownie.php">Brownie</a>
                <a href="cookies.php">Cookies</a>
                <a href="hot-beverages.php">Hot Beverages</a>
            </aside>
        </form>

        <!-- Products Section -->
        <div class="products">

            <h1 style="text-align:center;">Cakes</h1>

            <!-- Search Bar -->
            <div style="display:flex; justify-content:center; margin-bottom:15px;">
               <form method="GET" onsubmit="return false;">

                    <input id="search" type="text" name="search" placeholder="Search cakes..."
                        value="<?= htmlspecialchars($search); ?>"
                        style="width:300px; padding:8px; border:1px solid var(--main-color); border-radius:6px;">

                </form>
            </div>

            <!-- Sort -->
            <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
                <form method="GET">
                    <select name="sort" onchange="this.form.submit()"
                        style="padding:8px; border-radius:6px; border:1px solid var(--main-color);">
                        <option value="">Featured</option>
                        <option value="high" <?= ($sort == "high") ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="low" <?= ($sort == "low") ? 'selected' : ''; ?>>Price: Low to High</option>
                    </select>
                </form>
            </div>

            <!-- Product Grid -->
            <div class="product-grid" id="productList">

                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        echo "<div class='product'>";
                        echo "<a href='product_details.php?id=" . $row['id'] . "' style='text-decoration:none; color:black;'>";

                        echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' 
                            style='width:100%; height:220px; border-radius:10px;'>";

                        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<p><strong>₹" . htmlspecialchars($row['price']) . "</strong></p>";

                        // Stock info
                        if ($row['stock'] <= 0) {
                            echo "<p class='out-of-stock'>❌ Out of stock</p>";
                        } elseif ($row['stock'] <= 10) {
                            echo "<p class='low-stock'>⚠️ Only " . $row['stock'] . " left!</p>";
                        }

                        echo "</a>";

                        // Add to cart
                        if ($row['stock'] > 0) {
                            echo "<form method='POST'>
                                    <input type='hidden' name='product_id' value='" . $row['id'] . "'>
                                    <button type='submit' name='addtocart' 
                                    style='background:var(--main-color); color:white; padding:8px 15px; border:none; border-radius:8px;'>
                                        Add to Cart
                                    </button>
                                  </form>";
                        } else {
                            echo "<button disabled class='out-of-stock'>Out of Stock</button>";
                        }

                        echo "</div>";
                    }
                } else {
                    echo "<p style='text-align:center;'>No cakes found.</p>";
                }
                ?>

            </div>

        </div>
    </div>

    <script>
        // Auto-submit filters
        document.querySelectorAll("input[name='cakeType']").forEach(r => {
            r.addEventListener("change", () => r.closest("form").submit());
        });

        document.querySelectorAll("input[name='qty[]']").forEach(c => {
            c.addEventListener("change", () => c.closest("form").submit());
        });
    </script>
    <script>
        // Hover effect
        document.querySelectorAll('.product').forEach(p => {
            const name = p.querySelector('.pname');
            p.addEventListener('mouseenter', () => name.classList.add('hovered'));
            p.addEventListener('mouseleave', () => name.classList.remove('hovered'));
        });

        // Live search
        document.getElementById('search').addEventListener('keyup', function () {
            let text = this.value;
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search_cakes.php?search=" + encodeURIComponent(text), true);
            xhr.onload = function () {
                if (this.status === 200) {
                    document.getElementById("productList").innerHTML = this.responseText;
                }
            };
            xhr.send();
        });

    </script>

</body>

</html>