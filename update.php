<?php
session_start();
include 'auth_check.php'; // Ensure user is logged in

// ---------------- DB Connection ----------------
$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// ---------------- Get current user's email from session ----------------
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['user']; // Email stored during login

// ---------------- Fetch User Data ----------------
$sql = "SELECT * FROM register WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user)
    die("User not found!");

// ---------------- Update User ----------------
if (isset($_POST['update'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Update password only if entered
    if (!empty($_POST['password'])) {
        $new_pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    } else {
        $new_pass_hash = $user['pass']; // keep old password
    }

    $update_sql = "UPDATE register SET fname=?, lname=?, mono=?, address=?, pass=? WHERE email=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssss", $fname, $lname, $phone, $address, $new_pass_hash, $email);

    if ($update_stmt->execute()) {
        echo "<script>alert('Profile updated successfully!');</script>";
        echo "<script>window.location.href='update.php';</script>";
        exit;
    } else {
        echo "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>

    <link rel="stylesheet" href="navbar.css">

    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background-color: #fce4ec;
        }

        .container {
            margin-top: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .opacity {
            width: 420px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 15px;
            font-size: 26px;
        }

        label {
            color: #880e4f;
            font-weight: 600;
            display: block;
            margin-top: 12px;
            font-size: 15px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #e91e63;
            outline: none;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        input:disabled {
            background: #f7f7f7;
            color: #a0a0a0;
        }

        .control {
            text-align: center;
            margin-top: 18px;
        }

        .control button {
            background-color: #e91e63;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .control button:hover {
            background-color: #c2185b;
            transform: scale(1.05);
        }

        @media (max-width: 480px) {
            .opacity {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header class="header">
        <a href="home.php" class="logo">
            <img src="images/logo2.png">
        </a>
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="home.php#categories">Categories</a>
            <a href="home.php#new-arrivals">New Arrivals</a>
            <a href="home.php#about">About</a>
            <a href="home.php#review">Review</a>
            <a href="home.php#contact">Contact</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="opacity">

            <h2>Update Profile</h2>

            <form method="post">

                <label>First Name</label>
                <input type="text" name="fname" value="<?= htmlspecialchars($user['fname']); ?>" required>

                <label>Last Name</label>
                <input type="text" name="lname" value="<?= htmlspecialchars($user['lname']); ?>" required>

                <label>Email (Cannot be changed)</label>
                <input type="email" value="<?= htmlspecialchars($user['email']); ?>" disabled>

                <label>Phone Number</label>
                <input type="text" name="phone" pattern="[0-9]{10}" value="<?= htmlspecialchars($user['mono']); ?>"
                    required>

                <label>Address</label>
                <textarea name="address" rows="4" required><?= htmlspecialchars($user['address']); ?></textarea>

                <label>New Password (Optional)</label>
                <input type="password" name="password" placeholder="Enter new password (or leave blank)">

                <div class="control">
                    <button type="submit" name="update">Update Profile</button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>