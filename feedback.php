<?php include 'auth_check.php'; ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "bakery_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedback (customer_name, email, message) 
            VALUES ('$customer_name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Thank you for your feedback!'); window.location='feedback.php';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="cake.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --main-color: #ff9aa2;
            --bg-gradient: linear-gradient(135deg, #ffd6d6, #ffb6c1);
            --card-bg: #fff3e8;
            --text-color: #5a3825;
            --hover-color: #ff8088;
        }

        body {
            background: var(--bg-gradient);
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding-top: 100px; /* Fix navbar overlap */
            color: var(--text-color);
        }

        /* ===== Navbar Fix ===== */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 15px 40px;
            background: var(--main-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
        }

        .header .logo img {
            width: 70px;
        }

        .navbar a {
            margin: 0 12px;
            text-decoration: none;
            color: white;
            font-size: 1rem;
            font-weight: 500;
        }

        .navbar a:hover {
            color: #ffe6ea;
        }

        .icons a {
            color: white;
            font-size: 1.5rem;
        }

        .logout-icon a {
            font-size: 0.9rem;
            text-decoration: none;
        }

        /* ===== Form Box ===== */
        .login-container {
            max-width: 400px;
            margin: 120px auto;
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            width: 120px;
            margin-bottom: 20px;
        }

        label {
            text-align: left;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #e2bfb3;
            border-radius: 8px;
            background: #fff;
            font-size: 1rem;
            color: var(--text-color);
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus {
            border-color: var(--main-color);
            box-shadow: 0 0 6px rgba(255, 154, 162, 0.5);
            outline: none;
        }

        button[type="submit"] {
            width: 100%;
            background-color: var(--main-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--hover-color);
            transform: scale(1.03);
        }

        .footer {
            font-size: 0.8rem;
            color: #7a5e4b;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <!-- ===== Navbar Section ===== -->
    <header class="header">
        <a href="home.php" class="logo">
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
            <a href="cart.php">🛒</a>
        </div>

        <div class="logout-icon">
            <a href="logout.php" style="background:white; color:var(--main-color); padding:7px 15px; border-radius:20px;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </header>

    <!-- ===== Feedback Form ===== -->
    <div class="login-container">
        <img src="images/logo2.png" alt="Bakery Logo" class="logo">

        <h2>Send us your Feedback</h2>

        <form action="" method="POST">
            <label>Your Name</label>
            <input type="text" name="customer_name" required placeholder="Enter your name">

            <label>Email</label>
            <input type="email" name="email" required placeholder="Enter your email">

            <label>Your Feedback</label>
            <textarea name="message" rows="4" required placeholder="Write your feedback"></textarea>

            <button type="submit">Submit Feedback</button>
        </form>

        <p class="footer">We appreciate your feedback ❤️</p>
    </div>

</body>
</html>
