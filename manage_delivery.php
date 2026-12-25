<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Delivery Persons</title>
<style>
.content { margin-left:250px; padding:20px; margin-top:100px; }
h2 { color:#6B5B50; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
table, th, td { border:1px solid #DDD; }
th, td { padding:10px; text-align:left; }
th { background:#FFB6B9; color:#6B5B50; }
button { background:#FFB6B9; border:none; padding:6px 12px; border-radius:5px; cursor:pointer; }
button:hover { background:#FF6B6B; color:#fff; }
.status-Available {padding:3px 8px; border-radius:4px; }
.status-On\ Delivery {padding:3px 8px; border-radius:4px; }
.status-Inactive {padding:3px 8px; border-radius:4px; }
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
    <th>Phone</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM delivery_persons ORDER BY id DESC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td><span class='status-{$row['status']}'>{$row['status']}</span></td>
            <td>
                <a href='edit_delivery.php?id={$row['id']}'><button>Edit</button></a>
                <a href='delete_delivery.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'><button>Delete</button></a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No delivery persons found</td></tr>";
}
?>
</table>
</div>
</body>
</html>
