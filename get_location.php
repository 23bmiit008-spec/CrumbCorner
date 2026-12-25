
<?php include 'auth_check.php'; ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "bakery_db");
$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

$query = "
    SELECT latitude, longitude 
    FROM delivery_live_location 
    WHERE order_id = '$order_id'
    ORDER BY updated_at DESC 
    LIMIT 1
";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

echo json_encode([
    "lat" => $data['latitude'] ?? null,
    "lng" => $data['longitude'] ?? null,
]);
?>