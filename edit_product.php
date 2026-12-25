<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>
<style>
.content { margin-left: 250px; padding: 20px; margin-top: 80px; }
form { background: #FFF1E6; padding: 20px; border-radius: 10px; max-width: 500px; }
label { display: block; margin: 10px 0 5px; font-weight: bold; color: #6B5B50; }
input, textarea, select, button { width:100%; padding:10px; margin-bottom:15px; border:1px solid #DDD; border-radius:6px; }
textarea { resize: vertical; min-height:80px; }
img { margin:10px 0; max-width:120px; border-radius:6px; }
button { background:#FFB6B9; border:none; cursor:pointer; font-weight:bold; }
button:hover { background:#FF6B6B; color:white; }
</style>
</head>
<body>

<div class="content">
<h2>Edit Product</h2>

<?php
if(!isset($_GET['id'])) { echo "<p style='color:red;'>Product ID is missing.</p>"; exit; }
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE id=$id");
if($result->num_rows == 0){ echo "<p style='color:red;'>Product not found.</p>"; exit; }
$product = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    if($category === "Cake" || $category === "Brownie" || $category === "Cookies") {
        $type = $_POST['type'] ?? '';
    } elseif($category === "Hot Beverages") {
        $type = '-';
    } else {
        $type = '';
    }

    $image = $product['image'];
    if(!empty($_FILES['image']['name'])){
        $targetDir = "uploads/";
        if(!file_exists($targetDir)) mkdir($targetDir,0777,true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        if(move_uploaded_file($_FILES["image"]["tmp_name"],$targetFile)){
            $image = $fileName;
            if(!empty($product['image']) && file_exists($targetDir.$product['image'])) unlink($targetDir.$product['image']);
        }
    }

    $sql = "UPDATE products SET name='$name', description='$description', price='$price', category='$category', stock='$stock', type='$type', image='$image' WHERE id=$id";
    if($conn->query($sql)){ header("Location: manage_products.php?msg=updated"); exit; }
    else { echo "<p style='color:red;'>Error: ".$conn->error."</p>"; }
}
?>

<form method="POST" enctype="multipart/form-data">
<label>Product Name</label>
<input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

<label>Description</label>
<textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

<label>Price (₹)</label>
<input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>

<label>Category</label>
<select name="category" id="category" onchange="updateTypeOptions()" required>
    <option value="Cake" <?php if($product['category']=='Cake') echo 'selected';?>>Cake</option>
    <option value="Brownie" <?php if($product['category']=='Brownie') echo 'selected';?>>Brownie</option>
    <option value="Cookies" <?php if($product['category']=='Cookies') echo 'selected';?>>Cookies</option>
    <option value="Hot Beverages" <?php if($product['category']=='Hot Beverages') echo 'selected';?>>Hot Beverages</option>
</select>

<div id="typeSection" style="display:none;">
<label>Type</label>
<select name="type" id="typeSelect" required>
    <option value="">-- Select Type --</option>
</select>
</div>

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>

<label>Current Image</label><br>
<?php if(!empty($product['image'])): ?>
<img src="uploads/<?php echo $product['image'];?>" alt="Product Image">
<?php else: ?>
<p>No image uploaded</p>
<?php endif; ?>

<label>Upload New Image</label>
<input type="file" name="image">

<button type="submit">Update Product</button>
</form>
</div>

<script>
function updateTypeOptions(){
    const category = document.getElementById("category").value;
    const typeSection = document.getElementById("typeSection");
    const typeSelect = document.getElementById("typeSelect");

    typeSelect.innerHTML = "<option value=''>-- Select Type --</option>";

    if(category==="Cake"){
        typeSection.style.display="block";
        ["500 Gram","1 Kg","2 Kg"].forEach(opt=>{const option=document.createElement("option"); option.value=opt; option.text=opt; if("<?php echo $product['type'];?>"==opt) option.selected=true; typeSelect.appendChild(option);});
    } else if(category==="Brownie"||category==="Cookies"){
        typeSection.style.display="block";
        ["Egg","Eggless"].forEach(opt=>{const option=document.createElement("option"); option.value=opt; option.text=opt; if("<?php echo $product['type'];?>"==opt) option.selected=true; typeSelect.appendChild(option);});
    } else typeSection.style.display="none";
}
window.onload = updateTypeOptions;
</script>
</body>
</html>
