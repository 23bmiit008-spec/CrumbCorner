<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "bakery_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Page protection
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['admin']) && !in_array($current_page, ['admin_login.php', 'logout.php'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #FFF9F4;
}

/* 🌸 Header */
.header {
    background: #FFB6B9;
    color: #6B5B50;
    padding: 18px 25px;
    font-weight: bold;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    box-sizing: border-box;
}

/* Left side (Logo + Title) */
.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}
.header-left img {
    height: 65px;
    width: 65px;
    border-radius: 50%;
    object-fit: cover;
}
.header-left span {
    font-size: 22px;
    font-weight: bold;
    color: #6B5B50;
}

/* Right side (Welcome + Logout) */
.header-right {
    font-size: 16px;
    color: #6B5B50;
    display: flex;
    align-items: center;
    gap: 18px;
    font-weight: 600;
}

.header-right span {
    color: #6B5B50;
}

/* Add vertical divider between Welcome and Logout */
.header-right .divider {
    width: 1px;
    height: 22px;
    background-color: #6B5B50;
    opacity: 0.5;
}

.header-right a {
    color: #6B5B50;
    text-decoration: none;
    transition: 0.3s;
    font-weight: bold;
}
.header-right a:hover {
    color: #FF6B6B;
}

/* Sidebar alignment */
.sidebar {
    top: 90px;
}

/* Sidebar */
.sidebar {
    width: 230px;
    height: calc(100vh - 90px);
    background: #FFF1E6;
    position: fixed;
    top: 90px; /* same as header height */
    left: 0;
    padding: 15px 10px;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}
 
.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.sidebar ul li {
    margin: 15px 0;
}
.sidebar ul li a {
    color: #6B5B50;
    text-decoration: none;
    display: block;
    padding: 10px 15px;
    border-radius: 6px;
    transition: 0.3s;
}
.sidebar ul li a:hover {
    background: #FFB6B9;
    color: #fff;
}

/* Main Content */
.content {
    margin-left: 250px;
    padding: 20px;
    margin-top: 100px;
    color: #6B5B50;
}
</style>
</head>
<body>
<div class="header">
    <div class="header-left">
        <img src="uploads/logo1.png" alt="Logo">
        <span>Crumb Corner Admin Panel</span>
    </div>

    <div class="header-right">
        <span>Welcome, <?php echo ucfirst($_SESSION['admin']); ?></span>
        <div class="divider"></div>
        <a href="logout.php">Logout</a>
    </div>
</div>



<div class="sidebar">
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_products.php">Products</a></li>
        <li><a href="manage_orders.php">Orders</a></li>
        <li><a href="manage_customers.php">Customers</a></li>
        <li><a href="manage_feedback.php">Feedback</a></li>
    </ul>
</div>


<div class="content">
<!-- Your page-specific content starts here -->
</div>
</body>
</html>