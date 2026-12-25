<?php
include 'index.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM delivery_persons WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $sql = "UPDATE delivery_persons SET name='$name', email='$email', status='$status' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: delivery_persons.php");
        exit();
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Delivery Person</title>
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
    <h2>Edit Delivery Person</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?= $row['name'] ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= $row['email'] ?>" required>

      <label>Status</label>
      <select name="status" required>
        <option value="Free" <?= $row['status']=='Free'?'selected':'' ?>>Free</option>
        <option value="Busy" <?= $row['status']=='Busy'?'selected':'' ?>>Busy</option>
      </select>

      <button type="submit">Update Delivery Person</button>
    </form>
  </div>
</body>
</html>
