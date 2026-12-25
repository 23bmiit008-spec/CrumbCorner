<?php include 'auth_check.php'; ?>

<?php
    $conn = mysqli_connect("localhost", "root", "", "bakery_db");

    $order_id = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
    $lat = $_POST['lat'] ?? null;
    $lng = $_POST['lng'] ?? null;

    if ($order_id && $lat && $lng) {
        $exists = mysqli_query($conn, "SELECT id FROM delivery_live_location WHERE order_id = '$order_id'");
        if (mysqli_num_rows($exists) > 0) {
            mysqli_query($conn, "
                UPDATE delivery_live_location 
                SET latitude='$lat', longitude='$lng', updated_at=NOW()
                WHERE order_id='$order_id'
            ");
        } else {
            mysqli_query($conn, "
                INSERT INTO delivery_live_location (order_id, latitude, longitude, updated_at)
                VALUES ('$order_id', '$lat', '$lng', NOW())
            ");
        }

        echo "<p>✅ Location updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>Missing order_id, lat, or lng!</p>";
    }
?>
<form method="post">
    <label>Order ID:</label>
    <input name="order_id" value="1"><br><br>
    <label>Latitude:</label>
    <input name="lat" value="21.1710"><br><br>
    <label>Longitude:</label>
    <input name="lng" value="72.8320"><br><br>
    <button type="submit">Update</button>
</form>