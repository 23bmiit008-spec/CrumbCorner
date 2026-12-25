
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

// ✅ Handle sorting and search
$sort = $_GET['sort'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM products WHERE LOWER(category) = 'Hot Beverages'";

// 🔍 Optional search by product name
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
    $sql .= " ORDER BY id DESC"; // default (featured)
}

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hot Beverages</title>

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
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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
    </style>
</head>

<body>

    <!-- Navbar -->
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

        <!-- Left Filter Menu -->
        <aside class="filter">
            <h2>Products</h2>
            <hr>
            <a href="cake.php">Cakes</a>
            <a href="brownie.php">Brownies</a>
            <a href="cookies.php">Cookies</a>
            <a href="hot-beverages.php">Hot Beverages</a>
        </aside>

        <div class="products">

            <!-- ✅ Heading -->
            <div style="display:flex; justify-content:center; margin-bottom:10px;">
                <h1>Hot Beverages</h1>
            </div>

            <!-- ✅ Search -->
            <div style="display:flex; justify-content:center; margin-bottom:15px;">
                <input type="text" id="searchHot" placeholder="Search hot beverages..."
                    style="width:300px; padding:8px; border:1px solid var(--main-color); border-radius:6px;">
            </div>

            <!-- ✅ Sort -->
            <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
                <form method="GET">
                    <select name="sort" onchange="this.form.submit()"
                        style="padding:6px; border:1px solid var(--main-color); border-radius:6px; color:var(--black);">
                        <option value="">Featured</option>
                        <option value="high">High to Low</option>
                        <option value="low">Low to High</option>
                    </select>
                </form>
            </div>

            <!-- ✅ Product Grid -->
            <div class="product-grid" id="hotList">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $stock = isset($row['stock']) ? (int) $row['stock'] : 0;
                        ?>
                        <div class="product">
                            <a href="product_details.php?id=<?= $row['id'] ?>" style="text-decoration:none; color:inherit;">
                                <img src="uploads/<?= htmlspecialchars($row['image']) ?>"
                                    alt="<?= htmlspecialchars($row['name']) ?>">
                                <h3 class="pname"><?= htmlspecialchars($row['name']) ?></h3>
                                <p><strong>₹<?= htmlspecialchars($row['price']) ?></strong></p>
                            </a>

                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                <?php if ($stock > 0): ?>
                                    <button type="submit" name="addtocart">Add to Cart</button>
                                <?php else: ?>
                                    <button type="button" disabled style="background-color:gray;">Out of Stock</button>
                                <?php endif; ?>
                            </form>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='text-align:center; width:100%;'>No hot beverages found.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>

    <script>
        // ✅ Hover Title Color
        document.querySelectorAll('.product').forEach(p => {
            const name = p.querySelector('.pname');
            p.addEventListener('mouseenter', () => name.classList.add('hovered'));
            p.addEventListener('mouseleave', () => name.classList.remove('hovered'));
        });

        // ✅ Live Search AJAX
        document.getElementById('searchHot').addEventListener('keyup', function () {
            let text = this.value;

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search_hot.php?search=" + text, true);

            xhr.onload = function () {
                if (this.status === 200) {
                    document.getElementById("hotList").innerHTML = this.responseText;
                }
            };
            xhr.send();
        });
    </script>

</body>

</html>