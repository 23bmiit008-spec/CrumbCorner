<?php include 'auth_check.php'; ?>

<?php
$conn = new mysqli("localhost", "root", "", "bakery_db");

$search = $_GET['search'];

$sql = "SELECT * FROM products WHERE category='Cookies' AND name LIKE '%$search%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
        <div class='product'>
          <img src='uploads/{$row['image']}' alt='{$row['name']}'>
          <h3 class='pname'>{$row['name']}</h3>
          
          <p><strong>₹{$row['price']}</strong></p>
          <button>Add to Cart</button>
        </div>";
    }
} else {
    echo "<p>No cookies found.</p>";
}
