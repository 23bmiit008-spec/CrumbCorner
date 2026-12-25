<?php
include 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>

    <style>
        .content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 80px;
        }

        .box {
            background: #FFF1E6;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 15px;
            color: #6B4F4F;
        }

        .add-product-link {
            display: inline-block;
            margin-bottom: 20px;
        }

        .add-btn {
            background: #FFB6B9;
            color: #6B4F4F;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .add-btn:hover {
            background: #FF6B6B;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #FFD6D6;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            padding: 12px;
            text-align: left;
            background: #FFB6B9;
            color: #6B4F4F;
        }

        td {
            padding: 12px;
            background: #FFF6F6;
            vertical-align: middle;
        }

        .prod-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .action-btn-container {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-btn {
            background: #FF6B6B;
            color: white;
        }

        .delete-btn {
            background: #FF6B6B;
            color: white;
        }
    </style>
</head>

<body>

    <div class="content">
        <div class="box">
            <h2>Manage Products</h2>

            <a href="add_product.php" class="add-product-link">
                <button class="add-btn">+ Add Product</button>
            </a>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>

                <?php
                $result = $conn->query("SELECT * FROM products ORDER BY id DESC");

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        // Fix: Avoid undefined key warning
                        $typeValue = isset($row['type']) ? $row['type'] : '-';

                        // For Hot Beverages type must always be "-"
                        $typeDisplay = ($row['category'] === "Hot Beverages") ? '-' : $typeValue;

                        echo "<tr>
            <td>{$row['id']}</td>
            <td><img src='uploads/{$row['image']}' class='prod-img'></td>
            <td>{$row['name']}</td>
            <td>{$row['description']}</td>
            <td>{$row['category']}</td>
            <td>{$typeDisplay}</td>
            <td>₹{$row['price']}</td>
            <td>{$row['stock']}</td>
            <td>
                <div class='action-btn-container'>
                    <a href='edit_product.php?id={$row['id']}'><button class='action-btn edit-btn'>Edit</button></a>
                    <a href='delete_product.php?id={$row['id']}'><button class='action-btn delete-btn'>Delete</button></a>
                </div>
            </td>
        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9' style='text-align:center; padding:20px;'>No products found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

</body>

</html>