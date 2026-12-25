<?php
include 'auth_check.php'; // This already has session_start()

// Database connection
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['user']; // Logged-in user's email

// Fetch customer entry if exists
$customerCheck = $conn->prepare("SELECT id FROM customers WHERE email = ?");
$customerCheck->bind_param("s", $email);
$customerCheck->execute();
$customerResult = $customerCheck->get_result();
$customer = $customerResult->fetch_assoc();
$customerCheck->close();

if (isset($_POST['delete'])) {

    // Delete from register table
    $deleteUser = $conn->prepare("DELETE FROM register WHERE email = ?");
    $deleteUser->bind_param("s", $email);
    $deleteUser->execute();
    $deleteUser->close();

    // Delete customer record if exists
    if ($customer) {
        $deleteCustomer = $conn->prepare("DELETE FROM customers WHERE email = ?");
        $deleteCustomer->bind_param("s", $email);
        $deleteCustomer->execute();
        $deleteCustomer->close();
    }

    // Logout user
    session_unset();
    session_destroy();

    echo "<script>alert('Your account has been deleted successfully!');</script>";
    echo "<script>window.location.href='register.php';</script>";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Account</title>
    <style>
        body {
            background: #ffe6eb;
            font-family: Arial, sans-serif;
        }

        .box {
            width: 380px;
            margin: 120px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h2 {
            color: #d81b60;
        }

        button {
            padding: 12px 25px;
            border: none;
            background: #d81b60;
            color: white;
            cursor: pointer;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        button:hover {
            background: #ad1457;
        }

        .cancel {
            background: gray;
            margin-left: 10px;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Delete Account</h2>
        <p>Are you sure you want to permanently delete your account?</p>

        <form method="POST">
            <button type="submit" name="delete">Yes, Delete My Account</button>
            <a href="update.php"><button type="button" class="cancel">Cancel</button></a>
        </form>
    </div>

</body>

</html>