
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

    // ✅ Handle sorting and searching
    $sort = $_GET['sort'] ?? '';
    $search = $_GET['search'] ?? '';

    $sql = "SELECT * FROM products WHERE LOWER(category) = 'cakes'";

    // 🔍 Search filter
    if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND name LIKE '%$search%'";
    }

    // 🔽 Sorting logic
    if ($sort === "high") {
        $sql .= " ORDER BY price DESC";
    } elseif ($sort === "low") {
        $sql .= " ORDER BY price ASC";
    } else {
        $sql .= " ORDER BY id DESC"; // default (featured or newest)
    }
    $result = $conn->query($sql);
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

    <!-- Page Layout -->
    <div class="page">

        <!-- Filter Sidebar -->
        <aside class="filter">
            <h2>Filteration</h2>
            <hr>

            <div class="filter-group">
                <h3>Cake Type</h3>
                <label><input type="radio" name="cakeType" value="egg"> Egg</label>
                <label><input type="radio" name="cakeType" value="eggless"> Eggless</label>
            </div>

            <div class="filter-group">
                <h3>Quantity</h3>
                <label><input type="checkbox" name="qty" value="2kg"> 2 Kg</label>
                <label><input type="checkbox" name="qty" value="1kg"> 1 Kg</label>
                <label><input type="checkbox" name="qty" value="500g"> 500 Gram</label>
            </div>

            <hr>

            <div class="filter-group">
                <h3>Products</h3>
                <a href="cake.php">Cakes</a>
                <a href="brownie.php">Brownie</a>
                <a href="cookies.php">Cookies</a>
                <a href="hot-beverages.php">Hot Beverages</a>
            </div>
        </aside>

        <!-- Products -->
        <div class="products">

            <div style="display:flex; justify-content:center; margin-bottom:10px;">
                <h1>Cakes</h1>
            </div>

            <!-- Search Bar -->
            <div style="display:flex; justify-content:center; margin-bottom:15px;">
                <form method="GET" style="display:flex; gap:8px;">
                    <input type="text" id="search" name="search" placeholder="Search cakes..." value=""
                        style="width:300px; padding:8px 12px; border:1px solid var(--main-color); border-radius:6px;">
                </form>
            </div>

            <!-- Sort -->
            <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
                <form method="GET">
                    <select name="sort" onchange="this.form.submit()"
                        style="padding:7px 12px; border:1px solid var(--main-color); border-radius:6px; background:var(--bg-color); color:var(--black); cursor:pointer;">
                        <option value="">Featured</option>
                        <option value="high">Price:High to Low</option>
                        <option value="low">Price:Low to High</option>
                    </select>
                </form>
            </div>

            <!-- Product Grid -->
            <div class="product-grid" id="productList">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='product'>";
                        echo "<a href='product_details.php?id=" . $row['id'] . "' style='text-decoration:none; color:inherit; display:block;'>";

                        echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'>";
                        echo "<h3 class='pname'>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<p><strong>₹" . htmlspecialchars($row['price']) . "</strong></p>";

                        // Stock info
                        if (isset($row['stock'])) {
                            if ($row['stock'] <= 0) {
                                echo "<p class='out-of-stock'>❌ Out of stock</p>";
                            } elseif ($row['stock'] <= 10) {
                                echo "<p class='low-stock'>⚠️ Only " . $row['stock'] . " left!</p>";
                            }
                        }

                        echo "</a>"; // close the clickable link
                
                        // Add to Cart button (outside the link to prevent accidental add when clicking)
                        if ($row['stock'] > 0) {
                            echo "<form method='POST'>";
                            echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                            echo "<button type='submit' name='addtocart'>Add to Cart</button>";
                            echo "</form>";
                        } else {
                            echo "<button class='out-of-stock' disabled>Out of Stock</button>";
                        }

                        echo "</div>";
                    }
                } else {
                    echo "<p>No cakes found.</p>";
                }
                ?>
            </div>

        </div>
    </div>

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
            xhr.open("GET", "search_cakes.php?search=" + text, true);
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