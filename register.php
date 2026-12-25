<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>

<head>
    <meta charset="UTF-8">
    <title></title>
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
            <h2>User Registration</h2>
            <form action="" method="post">
                <label for="name">First Name:</label>
                <input type="text" id="name" name="fname" placeholder="Enter first name" pattern="[A-Za-z\s]+" reqired>

                <label for="name">Last Name:</label>
                <input type="text" id="name" name="lname" placeholder="Enter last name" pattern="[A-Za-z\s]+" reqired>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required placeholder="Enter E-mail address" />

                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required placeholder="Enter mobile no" />

                <label for="address">Address:</label>
                <textarea id="address" name="address" rows="4" cols="50" placeholder="Enter your full address here..."
                    required></textarea>
                <label for="password">Create Password:</label>
                <input type="password" id="password" name="password" required placeholder="Enter password" />

                <label for="password">Confirm Password:</label>
                <input type="password" id="password" name="cpassword" required placeholder="Enter Confirm Password" />

                <div class="controal">
                    <button type="submit" name="submit">Register</button>
                    <button type="submit" name="reset">Reset</button>
                </div>
                <br><a href="login.php">
                    <p style="color:red;">If already Registered ? Login</p>
                </a>
            </form>
        </div>
    </div>

    
    <?php
    session_start(); // ✅ Start session first
    
    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bakery_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['submit'])) {
        $fname = trim($_POST['fname']);
        $lname = trim($_POST['lname']);
        $email = trim($_POST['email']);
        $mono = trim($_POST['phone']);   // column name = mono
        $pass = $_POST['password'];
        $c_pass = $_POST['cpassword'];
        $address = $_POST['address'];

        // Check if passwords match
        if ($pass !== $c_pass) {
            echo "<p style='color:red'>Passwords do not match!</p>";
        } else {
            // ✅ Hash password
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

            // Prepare SQL query
            $sql = "INSERT INTO Register (fname, lname, email, mono, pass, address) 
            VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $fname, $lname, $email, $mono, $hashed_pass, $address);


            if ($stmt->execute()) {
                // ✅ Store user in session
                $_SESSION['name'] = $email;
                header("Location: login.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    }
    $conn->close();
    ?>

    <script src="script.js"> </script>
</body>

</html>