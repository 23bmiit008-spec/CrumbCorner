<?php include 'index.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Delivery Person</title>
  <style>
    .content {
      margin-left: 250px;
      padding: 20px;
      margin-top: 80px;
    }
    form {
      background: #FFF1E6;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 500px;
    }
    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #6B5B50;
    }
    input, select, button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #DDD;
      border-radius: 6px;
    }
    button {
      background: #FFB6B9;
      border: none;
      cursor: pointer;
      font-weight: bold;
      color: #6B5B50;
    }
    button:hover {
      background: #FF6B6B;
      color: white;
    }
  </style>
</head>
<body>
  <div class="content">
    <h2>Add Delivery Person</h2>

    <?php
    // database connection
    $conn = mysqli_connect("localhost", "root", "", "bakery_db");
    if (!$conn) {
        die("<p style='color:red;'>Database connection failed: " . mysqli_connect_error() . "</p>");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $status = mysqli_real_escape_string($conn, $_POST['status']);

        $check = mysqli_query($conn, "SELECT * FROM delivery_persons WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            echo "<p style='color:red;'>This email is already registered!</p>";
        } else {
            $sql = "INSERT INTO delivery_persons (name, email, password, status)
                    VALUES ('$name', '$email', '$password', '$status')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>
                        alert('Delivery Person Added Successfully!');
                        window.location.href='delivery_persons.php';
                      </script>";
                exit();
            } else {
                echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
            }
        }
    }
    ?>

    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Status</label>
      <select name="status" required>
        <option value="">-- Select Status --</option>
        <option value="Free">Free</option>
        <option value="Busy">Busy</option>
      </select>

      <button type="submit">Add Delivery Person</button>
    </form>
  </div>
</body>
</html>
