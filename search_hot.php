
<?php include 'auth_check.php'; ?>

<?php
$conn = new mysqli("localhost", "root", "", "bakery_db");

$search = isset($_GET['search']) ? $_GET['search'] : "";
$search = $conn->real_escape_string($search);

$sql = "SELECT * FROM products WHERE category='hot-beverages'";

if ($search != "") {
    $sql .= " AND name LIKE '%$search%'";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $price = htmlspecialchars($row['price']);
        $img = 'uploads/' . htmlspecialchars($row['image']);

        echo "
        <a href='product_details.php?id={$row['id']}' style='text-decoration:none; color:inherit;'>
        <div class='product'>
            <img src='$img' alt='$name'>
            <h3 class='pname'>$name</h3>
            <p><strong>₹$price</strong></p>
            <button>Add to Cart</button>
        </div>
        </a>";
    }
} else {
    echo "<p>No hot beverages found.</p>";
}
?>