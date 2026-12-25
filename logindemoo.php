<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bakery_db");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

$msg = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user from register table
    $query = "SELECT * FROM register WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Check password
        if (isset($row['pass']) && password_verify($password, $row['pass'])) {

            // -----------------------------
            // 1️⃣ STORE LOGIN EMAIL
            // -----------------------------
            $_SESSION['user_email'] = $email;
            $_SESSION['fname'] = $row['fname'];

            // -----------------------------
            // 2️⃣ CHECK CUSTOMER TABLE ENTRY
            // -----------------------------
            $query2 = "SELECT id, name FROM customers WHERE email='$email' LIMIT 1";
            $result2 = mysqli_query($conn, $query2);

            if (mysqli_num_rows($result2) > 0) {
                // Customer exists
                $row2 = mysqli_fetch_assoc($result2);
                $_SESSION['customer_id'] = $row2['id'];
                $_SESSION['customer_name'] = $row2['name'];
            } 
            else {
                // -----------------------------
                // 3️⃣ NO CUSTOMER ROW? CREATE ONE
                // -----------------------------
                $full_name = $row['fname'] . " " . $row['lname'];
                $phone = $row['mono'];
                $empty_address = "";

                $insert = "INSERT INTO customers (name, email, phone, address) 
                           VALUES ('$full_name', '$email', '$phone', '$empty_address')";
                mysqli_query($conn, $insert);

                $new_customer_id = mysqli_insert_id($conn);

                $_SESSION['customer_id'] = $new_customer_id;
                $_SESSION['customer_name'] = $full_name;
            }

            // -----------------------------
            // 4️⃣ REDIRECT AFTER LOGIN
            // -----------------------------
            header("Location:home.php");
            exit();

        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "No account found with that email.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | Crumb Corner</title>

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
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            display: block;
            margin: 0 auto 25px auto;
            width: 120px;
            height: auto;
        }

        h2 {
            font-weight: 600;
            font-size: 1.3rem;
            color: var(--text-color);
            margin-bottom: 25px;
        }

        label {
            text-align: left;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        input[type="email"],
        input[type="password"] {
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

        input[type="email"]:focus,
        input[type="password"]:focus {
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
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--hover-color);
            transform: scale(1.02);
        }

        a {
            color: var(--main-color);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            color: var(--hover-color);
        }

        p {
            font-size: 0.9rem;
        }

        .footer {
            font-size: 0.8rem;
            color: #7a5e4b;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <img src="images/logo2.png" alt="Crumb Corner Logo" class="logo">

        <h2>User Login</h2>
        <form method="POST">
            <label>Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <p style="color:red; text-align:center;"><?= $msg ?></p>

        <p>
            Don’t have an account? <a href="register.php">Sign Up</a><br>
            <a href="forgot_password.php">Forgot Password?</a>
        </p>

        <div class="footer">© 2025 Crumb Corner Bakery</div>
    </div>

</body>

</html>
