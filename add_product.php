<?php
include 'index.php';
ob_start();

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    // Handle Egg/Eggless & Weight
    $weight = "-";
    $egg_or_less = "-";

    if ($category === "Cakes") {
        $weight = $_POST['weight'] ?? "-";
        $egg_or_less = $_POST['egg_or_less'] ?? "-";
    } elseif ($category === "Brownie" || $category === "Cookies") {
        $egg_or_less = $_POST['egg_or_less'] ?? "-";
    }

    // Handle image upload
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir))
            mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $image = $fileName;
        }
    }

    // Insert product into DB
    $sql = "INSERT INTO products (name, description, price, category, stock, image, egg_or_less, weight)
            VALUES ('$name', '$description', '$price', '$category', '$stock', '$image', '$egg_or_less', '$weight')";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_products.php");
        exit();
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}

ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        body {
            background: #FFF7F3;
            font-family: Poppins, sans-serif;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            margin-top: 80px;
        }

        form {
            background: #FFF1E6;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 550px;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #6B5B50;
        }

        input,
        textarea,
        select,
        button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #E3C7B7;
            border-radius: 10px;
            font-size: 14px;
        }

        button {
            background: #FFB6B9;
            cursor: pointer;
            font-weight: bold;
            border: none;
        }

        button:hover {
            background: #FF6B6B;
            color: white;
        }
    </style>
</head>

<body>

    <div class="content">
        <h2>Add New Product</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" required>

            <label>Category</label>
            <select name="category" id="category" onchange="updateOptions()" required>
                <option value="">-- Select Category --</option>
                <option value="Cakes">Cakes</option>
                <option value="Brownie">Brownie</option>
                <option value="Cookies">Cookies</option>
                <option value="Hot Beverages">Hot Beverages</option>
            </select>

            <!-- Weight dropdown for Cakes -->
            <div id="weightSection" style="display:none;">
                <label>Select Weight</label>
                <select name="weight" id="weightSelect">
                    <option value="">-- Select Weight --</option>
                </select>
            </div>

            <!-- Egg/Eggless dropdown for Cakes, Brownie, Cookies -->
            <div id="eggSection" style="display:none;">
                <label>Egg or Eggless</label>
                <select name="egg_or_less" id="eggSelect">
                    <option value="">-- Select Option --</option>
                </select>
            </div>

            <label>Stock</label>
            <input type="number" name="stock" min="0" required>

            <label>Product Image</label>
            <input type="file" name="image">

            <button type="submit" name="add_product">Add Product</button>
        </form>
    </div>

    <script>
        function updateOptions() {

            const category = document.getElementById("category").value;

            const weightSection = document.getElementById("weightSection");
            const eggSection = document.getElementById("eggSection");

            const weightSelect = document.getElementById("weightSelect");
            const eggSelect = document.getElementById("eggSelect");

            // Reset visibility
            weightSection.style.display = "none";
            eggSection.style.display = "none";

            // Clear dropdowns
            weightSelect.innerHTML = "<option value=''>-- Select Weight --</option>";
            eggSelect.innerHTML = "<option value=''>-- Select Option --</option>";

            // Cakes → Show Weight + Egg/Eggless
            if (category === "Cakes") {
                weightSection.style.display = "block";
                ["500g", "1 kg", "2 kg"].forEach(opt => {
                    let o = document.createElement("option");
                    o.value = opt; o.text = opt;
                    weightSelect.appendChild(o);
                });

                eggSection.style.display = "block";
                ["egg", "eggless"].forEach(opt => {
                    let o = document.createElement("option");
                    o.value = opt; o.text = opt;
                    eggSelect.appendChild(o);
                });
            }

            // Brownie / Cookies → Only Egg/Eggless
            if (category === "Brownie" || category === "Cookies") {
                eggSection.style.display = "block";
                ["egg", "eggless"].forEach(opt => {
                    let o = document.createElement("option");
                    o.value = opt; o.text = opt;
                    eggSelect.appendChild(o);
                });
            }
        }
    </script>

</body>

</html>