<?php include 'auth_check.php'; ?>

<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "bakery_db");

$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

if (!$order_id) {
    echo "<p>Invalid Order ID!</p>";
    exit;
}

$query = "
    SELECT 
        o.id AS order_id,
        o.status,
        d.name AS delivery_person
    FROM orders o
    LEFT JOIN delivery_persons d ON o.delivery_person_id = d.id
    WHERE o.id = '$order_id'
";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<p>No order found for ID $order_id.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Track Order</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #fff5f7;
        }

        .info {
            margin: 10px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            display: inline-block;
        }

        #map {
            width: 100%;
            height: 400px;
            margin-top: 15px;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <h2>🚴 Track Your Delivery</h2>

    <div class="info">
        <p><b>Order ID:</b> <?= $order['order_id'] ?></p>
        <p><b>Status:</b> <?= htmlspecialchars($order['status']) ?></p>
        <p><b>Delivery Person:</b> <?= $order['delivery_person'] ?? 'Assigning...' ?></p>
    </div>
    <div id="map"></div>

    <script>
        let map, marker;

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 14,
                center: { lat: 21.1702, lng: 72.8311 } // Default Surat
            });

            marker = new google.maps.Marker({
                map: map,
                icon: "https://maps.google.com/mapfiles/kml/shapes/motorcycling.png"
            });

            fetchLocation();
        }

        function fetchLocation() {
            fetch("get_location.php?order_id=<?= $order_id ?>")
                .then(res => res.json())
                .then(data => {
                    if (data.lat && data.lng) {
                        const pos = {
                            lat: parseFloat(data.lat),
                            lng: parseFloat(data.lng)
                        };
                        marker.setPosition(pos);
                        map.setCenter(pos);
                    }
                })
                .catch(err => console.error("Error fetching location:", err));

            setTimeout(fetchLocation, 5000);
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_REAL_API_KEY_HERE&callback=initMap" async
        defer></script>
</body>

</html>