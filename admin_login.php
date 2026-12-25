<?php
session_start();

// ✅ Direct DB connection (no index.php include here)
$host = "localhost";
$user = "root";
$pass = "";
$db = "bakery_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // must match MD5 in DB

    $query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Crumb Corner</title>
<style>
/* 🌸 General Layout */
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #FFDDE2 40%, #FFB6B9 100%);
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* 🎀 Card Box */
.login-box {
    background: #FFF1E6;
    padding: 40px 50px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    width: 380px;
    text-align: center;
    animation: fadeIn 0.8s ease;
}

/* 🍰 Logo */
.login-box img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    margin-bottom: 10px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}

/* 🧁 Heading */
h2 {
    color: #6B5B50;
    font-size: 24px;
    margin-bottom: 25px;
}

/* 🌿 Inputs */
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #DDD;
    border-radius: 6px;
    font-size: 15px;
    transition: 0.3s;
}
input:focus {
    outline: none;
    border-color: #FFB6B9;
    box-shadow: 0 0 6px rgba(255,182,185,0.5);
}

/* 🍓 Button */
button {
    background: #FFB6B9;
    border: none;
    color: #6B5B50;
    font-weight: bold;
    padding: 12px 25px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background: #FF6B6B;
    color: white;
    box-shadow: 0 4px 10px rgba(255,107,107,0.4);
}

/* 🚨 Error Message */
.error {
    color: #E63946;
    background: #FFE5E5;
    padding: 8px;
    border-radius: 5px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* 💕 Footer Text */
.footer {
    margin-top: 15px;
    font-size: 13px;
    color: #6B5B50;
    opacity: 0.8;
}

/* ✨ Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
    <div class="login-box">
        <img src="uploads/logo1.png" alt="Bakery Logo">
        <h2>Crumb Corner Admin Login</h2>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="footer">© 2025 Crumb Corner Bakery</div>
    </div>
</body>
</html>
