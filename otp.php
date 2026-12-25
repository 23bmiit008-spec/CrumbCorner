<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['reset_email'])) {
    die("<p style='color:red'>Session expired. Please request OTP again!</p>");
}

if (isset($_POST['verify'])) {
    $otp = trim($_POST['otp']);
    $email = $_SESSION['reset_email'];

    $stmt = $conn->prepare("SELECT * FROM register WHERE email=? AND otp=?");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $current_time = date("Y-m-d H:i:s");
        if ($current_time > $user['otp_expiry']) {
            echo "<p style='color:red'>OTP expired! Please request again.</p>";
        } else {
            $_SESSION['otp_verified'] = true;
            header("Location: fpass.php");
            exit();
        }
    } else {
        echo "<p style='color:red'>Invalid OTP!</p>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <link rel="stylesheet" href="navbar.css" />
    <link rel="stylesheet" href="registerdesign.css" />
</head>
<body>
     <header class="header">
        <a href="home.html" class="logo">
            <img src="images\logo2.png">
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
            <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <div class="cart-icon"><i class="fa-solid fa-cart-arrow-down"></i></div>
            <div class="menu-icon"><i class="fa-solid fa-bars"></i></div>
        </div>

        <div class="search-form">
            <input type="search" name="search" id="search-box" placeholder="search here...">
            <label for="search-box" class="fa-solid fa-magnifying-glass"></label>
        </div>
    </header>
<div class="container">
    <div class="opacity">
        <h2>Verify OTP</h2>
        <form method="POST">
            <label>Enter OTP:</label>
            <input type="text" name="otp" required pattern="[0-9]{6}" maxlength="6" placeholder="Enter 6-digit OTP" />
            <div class="controal">
                <button type="submit" name="verify">Verify</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
