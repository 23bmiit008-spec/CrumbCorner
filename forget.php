<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';
require __DIR__ . '/src/Exception.php';

$conn = new mysqli("localhost", "root", "", "bakery_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if (isset($_POST['otp'])) {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT * FROM register WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $update = $conn->prepare("UPDATE register SET otp=?, otp_expiry=? WHERE email=?");
        $update->bind_param("sss", $otp, $expiry, $email);
        $update->execute();

        $_SESSION['reset_email'] = $email;

        $mail = new PHPMailer(true);
        try {
            // -----------------------------------
            // Gmail SMTP Settings (Updated)
            // -----------------------------------
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'crumbcorner8@gmail.com';  // your Gmail (unchanged)
            $mail->Password = 'ttko wehz ilgg vhta';      // your app password (unchanged)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender and Receiver
            $mail->setFrom('crumbcorner8@gmail.com', 'Crumb Corner');
            $mail->addAddress($email);

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body = "Your OTP is <b>$otp</b>. It is valid for 10 minutes.";

            $mail->send();
            header("Location: otp.php");
            exit();

        } catch (Exception $e) {
            $msg = "Mailer Error: " . $mail->ErrorInfo;
        }
    } else {
        $msg = "Email not registered!";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Forget Password</title>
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
            <h2>Forget Password</h2>
            <form action="" method="POST">
                <label>Email:</label>
                <input type="email" name="email" required placeholder="Enter registered email" />
                <div class="controal">
                    <button type="submit" name="otp">Get OTP</button>
                    <button type="reset">Clear</button>
                </div>
            </form>
            <p style="color:red; text-align:center;"><?php echo $msg; ?></p>
        </div>
    </div>
</body>

</html>