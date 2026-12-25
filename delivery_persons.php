<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Delivery Persons</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #FFF9F4;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 80px;
        }
        h2 {
            color: #6B5B50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #DDD;
        }
        th, td {
            padding: 10px;
            text-align: left;
            vertical-align: top;
            color: #6B5B50;
        }
        th {
            background: #FFB6B9;
            color: #6B5B50;
        }
        button {
            background: #FFB6B9;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #FF6B6B;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="content">
        <h2>Manage Delivery Persons</h2>
        <a href="add_delivery.php"><button>Add Delivery Person</button></a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM delivery_persons ORDER BY id DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='edit_delivery.php?id={$row['id']}'><button>Edit</button></a>
                                <a href='delete_delivery.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this person?');\"><button>Delete</button></a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No delivery persons found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
