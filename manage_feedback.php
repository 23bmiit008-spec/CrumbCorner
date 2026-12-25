<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Feedback</title>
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
        .table-wrapper {
            overflow-x: auto;
            margin-top: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }
        table, th, td {
            border: 1px solid #DDD;
        }
        th, td {
            padding: 10px;
            text-align: left;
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
        .delete-btn {
            background: #FF6B6B;
            color: #fff;
        }
        .delete-btn:hover {
            background: #E63946;
        }
    </style>
</head>
<body>
    <div class="content">
        <h2>Manage Feedback</h2>
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['customer_name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['message']}</td>
                            <td>
                                <a href='delete_feedback.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this feedback?\")'>
                                    <button class='delete-btn'>Delete</button>
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No feedback found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>
