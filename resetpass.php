<?php include 'auth_check.php'; ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="navbar.css" />
    <link rel="stylesheet" href="registerdesign.css" />
</head>

<body>
    <!-- Navbar -->
    <section>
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

            <div class="logout-icon">
                <a href="logout.php" style="
                  background-color: white;
                  color: var(--main-color);
                  padding: 8px 15px;
                  border-radius: 20px;
                  font-size: 1rem;
                  text-decoration: none;">
                    Logout
                </a>
            </div>
        </header>
    </section>

    <div class="container">
        <div class="opacity">
            <h2>Change Password</h2>

            <form action="" method="POST">

                <label for="mono">Mobile Number:</label>
                <input type="tel" id="mono" name="mono" pattern="[0-9]{10}" required
                    placeholder="Enter Mobile Number" />

                <label>Current Password</label>
                <input type="password" name="current" placeholder="Enter Current Password" required />

                <label>Create New Password</label>
                <input type="password" name="newpass" placeholder="Enter New Password" required />

                <label>Re-Enter New Password</label>
                <input type="password" name="confirm" placeholder="Re-Enter New Password" required />

                <div class="controal">
                    <button type="submit" name="reset">Change Password</button>
                    <button type="reset">Clear</button>
                </div>

                <br>
                <a href="forget.php">
                    <p style="color:red;">Forgot Password?</p>
                </a>
            </form>
        </div>
    </div>

    <?php
    // ❌ REMOVED session_start() (already in auth_check.php)

    // DB Connection
    $conn = new mysqli("localhost", "root", "", "bakery_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_POST['reset'])) {
        $mono = trim($_POST['mono']);
        $currentPass = $_POST['current'];
        $newPass = $_POST['newpass'];
        $confirmPass = $_POST['confirm'];

        // New password match check
        if ($newPass !== $confirmPass) {
            echo "<p style='color:red'>❌ New passwords do not match!</p>";
        } else {

            // Fetch user by mobile number
            $sql = "SELECT * FROM register WHERE mono = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $mono);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();

                // Verify current password
                if (password_verify($currentPass, $row['pass'])) {
                    $hashedNewPass = password_hash($newPass, PASSWORD_DEFAULT);

                    // Update password
                    $updateSql = "UPDATE register SET pass = ? WHERE mono = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("ss", $hashedNewPass, $mono);

                    if ($updateStmt->execute()) {
                        echo "<script>alert('Password updated successfully!');</script>";
                        echo "<script>window.location='login.php';</script>";
                        exit();
                    } else {
                        echo "<p style='color:red'>Error updating password: " . $updateStmt->error . "</p>";
                    }
                    $updateStmt->close();
                } else {
                    echo "<p style='color:red'>❌ Current password is incorrect!</p>";
                }
            } else {
                echo "<p style='color:red'>❌ Mobile number not found!</p>";
            }
            $stmt->close();
        }
    }
    $conn->close();
    ?>

    <script src="script.js"></script>
</body>

</html>
    