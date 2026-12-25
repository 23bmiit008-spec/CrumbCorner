<?php include 'auth_check.php'; ?>
<?php
session_start();

/* ---------------- DATABASE ---------------- */
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

/* ---------------- CART INIT ---------------- */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ---------------- ADD TO CART ---------------- */
if (isset($_POST['addtocart'])) {
    $product_id = (int) $_POST['product_id'];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;

    echo "<p style='color:green; text-align:center;'>Product added to cart successfully!</p>";
}

/* ---------------- FILTERS ---------------- */
$sort = $_GET['sort'] ?? '';
$search = $_GET['search'] ?? '';
$brownie_type = $_GET['brownie_type'] ?? '';

$sql = "SELECT * FROM products WHERE LOWER(category)='brownie'";

/* SEARCH */
if (!empty($search)) {
    $searchEsc = $conn->real_escape_string($search);
    $sql .= " AND name LIKE '%$searchEsc%'";
}

/* EGG / EGGLESS */
if (!empty($brownie_type)) {
    $typeEsc = $conn->real_escape_string($brownie_type);
    $sql .= " AND egg_or_less = '$typeEsc'";
}

/* SORT */
if ($sort === "high") {
    $sql .= " ORDER BY price DESC";
} elseif ($sort === "low") {
    $sql .= " ORDER BY price ASC";
} else {
    $sql .= " ORDER BY id DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brownies</title>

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

        .filter {
            width: 260px;
            background: #fff;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        }

        .filter h2 {
            text-align: center;
            margin-bottom: 12px;
            color: var(--black);
        }

        .filter hr {
            margin: 8px 0 15px;
            border: 0;
            height: 1px;
            background: var(--gold);
        }

        .filter label,
        .filter a {
            display: block;
            color: var(--main-color);
            margin: 7px 0;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .products {
            flex: 1;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 22px;
        }

        .product {
            background: #fff;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .product:hover {
            transform: translateY(-6px);
        }

        .product img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product button {
            margin-top: 10px;
            background: var(--main-color);
            color: #fff;
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <section>
        <header class="header">
            <a href="home.php" class="logo"><img src="images/logo2.png" alt="Logo"></a>

            <nav class="navbar">
                <a href="home.php#home">Home</a>
                <a href="home.php#categories">Categories</a>
                <a href="home.php#new-arrivals">New Arrivals</a>
                <a href="home.php#review">Review</a>
                <a href="home.php#about">About</a>
                <a href="home.php#contact">Contact</a>
            </nav>

            <div class="icons">
                <a href="cart.php" style="color:white; text-decoration:none;">🛒</a>
            </div>

            <div class="logout-icon">
                <a href="logout.php"
                    style="background:white; color:var(--main-color); padding:8px 15px; border-radius:20px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </header>
    </section>

    <div class="page">

        <!-- FILTERS -->
        <form method="GET" class="filter" id="filterForm">
            <h2>Filtration</h2>
            <hr>

            <h3>Brownie Type</h3>
            <label><input type="radio" name="brownie_type" value="egg" <?= ($brownie_type == "egg") ? "checked" : ""; ?>>
                Egg</label>
            <label><input type="radio" name="brownie_type" value="eggless" <?= ($brownie_type == "eggless") ? "checked" : ""; ?>> Eggless</label>

            <hr>
            <h3>Products</h3>
            <a href="cake.php">Cakes</a>
            <a href="brownie.php">Brownie</a>
            <a href="cookies.php">Cookies</a>
            <a href="hot-beverages.php">Hot Beverages</a>
        </form>

        <!-- PRODUCTS SECTION -->
        <div class="products">
            <h1 style="text-align:center;">Brownies</h1>

            <!-- SEARCH -->
            <div style="display:flex; justify-content:center; margin-bottom:15px;">
                <input id="search" type="text" placeholder="Search brownies..."
                    style="width:300px; padding:8px; border:1px solid var(--main-color); border-radius:6px;">
            </div>

            <!-- SORT -->
            <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
                <select onchange="location.href='brownie.php?sort='+this.value'"
                    style="padding:8px; border-radius:6px; border:1px solid var(--main-color);">
                    <option value="">Featured</option>
                    <option value="high" <?= ($sort == "high") ? "selected" : ""; ?>>Price: High to Low</option>
                    <option value="low" <?= ($sort == "low") ? "selected" : ""; ?>>Price: Low to High</option>
                </select>
            </div>

            <!-- PRODUCT LIST -->
            <div class="product-grid" id="productList">
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        echo "<div class='product'>";
                        echo "<a href='product_details.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit;'>";

                        echo "<img src='uploads/" . htmlspecialchars($row['image']) . "'>";
                        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<p><strong>₹" . htmlspecialchars($row['price']) . "</strong></p>";

                        if ($row['stock'] <= 0) {
                            echo "<p style='color:red;'>Out of stock</p>";
                        } elseif ($row['stock'] <= 10) {
                            echo "<p style='color:orange;'>Only " . $row['stock'] . " left!</p>";
                        }

                        echo "</a>";

                        if ($row['stock'] > 0) {
                            echo "<form method='POST'>";
                            echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                            echo "<button type='submit' name='addtocart'>Add to Cart</button>";
                            echo "</form>";
                        } else {
                            echo "<button disabled style='background:gray;'>Out of Stock</button>";
                        }

                        echo "</div>";
                    }
                } else {
                    echo "<p style='text-align:center;'>No brownies found.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- ================= LIVE SEARCH SCRIPT ================= -->
    <script>
        document.getElementById("search").addEventListener("keyup", function () {
            let text = this.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search_brownies.php?search=" + encodeURIComponent(text), true);

            xhr.onload = function () {
                if (this.status === 200) {
                    document.getElementById("productList").innerHTML = this.responseText;
                }
            };

            xhr.send();
        });

        /* Auto-submit filters */
        document.querySelectorAll("input[name='brownie_type']").forEach(r => {
            r.addEventListener("change", () => document.getElementById("filterForm").submit());
        });
    </script>

</body>

</html>