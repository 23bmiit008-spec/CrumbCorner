<?php
include 'index.php';

if (!isset($_GET['id'])) {
    echo "<p style='color:red;'>Product ID is missing.</p>";
    exit;
}

$id = intval($_GET['id']);

// Get product info (to delete image later)
$result = $conn->query("SELECT * FROM products WHERE id=$id");
if ($result->num_rows == 0) {
    echo "<p style='color:red;'>Product not found.</p>";
    exit;
}
$product = $result->fetch_assoc();

// Delete product from database
$sql = "DELETE FROM products WHERE id=$id";
if ($conn->query($sql)) {
    // Delete image if exists
    $targetDir = "uploads/products/";
    if (!empty($product['image']) && file_exists($targetDir . $product['image'])) {
        unlink($targetDir . $product['image']);
    }

    echo "<script>
            alert('Product deleted successfully!');
            window.location.href = 'manage_products.php';
          </script>";
} else {
    echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
}
?>
