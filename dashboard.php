<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 80px;
        }
        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: flex-start;
        }
        .card {
            background: #FFF1E6;
            color: #4E4039;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            min-width: 200px;
            flex: 1 1 200px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            text-decoration: none;   /* remove underline */
        }
        .card i {
            font-size: 30px;
            margin-bottom: 10px;
            color: #FF6B6B;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .bar {
            height: 6px;
            border-radius: 4px;
            background-color: #81C784;
            margin-top: 10px;
        }
        @media screen and (max-width: 768px) {
            .content { margin-left: 0; }
            .cards { justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="content">
        <h2>Dashboard Overview</h2>
        <div class="cards">
            <?php
            $tables = ['products', 'orders', 'customers', 'feedback',];
$labels = ['Total Products', 'Total Orders', 'Total Customers', 'Feedbacks'];
$icons = ['fa-box', 'fa-cart-shopping', 'fa-users', 'fa-comment'];
$links = ['manage_products.php', 'manage_orders.php', 'manage_customers.php', 'manage_feedback.php'];

            foreach ($tables as $i => $table) {
                $res = $conn->query("SELECT COUNT(*) as total FROM $table");
                $row = $res->fetch_assoc();
                $width = min($row['total'] * 4, 100); // just for demo
                echo '<a href="'.$links[$i].'" class="card">
                        <i class="fa-solid '.$icons[$i].'"></i>
                        <div>'.$labels[$i].': '.$row['total'].'</div>
                        <div class="bar" style="width:'.$width.'%"></div>
                      </a>';
            }
            ?>
        </div>
    </div>
</body>
</html>
