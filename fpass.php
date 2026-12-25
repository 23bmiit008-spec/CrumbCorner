<?php
session_start();

// Block access if OTP is not verified
if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
    die("<p style='color:red'>Unauthorized access!</p>");
}

$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if (isset($_POST['reset'])) {
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    $email = $_SESSION['reset_email'];

    if ($pass !== $cpass) {
        $msg = "<p style='color:red'>Passwords do not match!</p>";
    } else {
        // Hash new password
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // IMPORTANT: The correct column name is `pass`, not `password`
        $update = $conn->prepare("UPDATE register 
                                  SET pass=?, otp=NULL, otp_expiry=NULL 
                                  WHERE email=?");

        $update->bind_param("ss", $hashed_pass, $email);

        if ($update->execute()) {
            $msg = "<p style='color:green'>Password reset successfully! <a href='login.php'>Login</a></p>";
            unset($_SESSION['reset_email'], $_SESSION['otp_verified']);
        } else {
            $msg = "<p style='color:red'>Error updating password!</p>";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="navbar.css" />
    <link rel="stylesheet" href="registerdesign.css" />
</head>

<body>
    <div class="container">
        <div class="opacity">
            <h2>Reset Password</h2>

            <?= $msg; ?>

            <form method="POST">
                <label>New Password:</label>
                <input type="password" name="pass" required placeholder="Enter new password" />

                <label>Confirm Password:</label>
                <input type="password" name="cpass" required placeholder="Confirm new password" />

                <div class="controal">
                    <button type="submit" name="reset">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>