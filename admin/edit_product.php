<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    die("Product ID not found.");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

$message = "";

if (isset($_POST['update_product'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $product['image'];

    if (!empty($_FILES['image']['name'])) {

        $image = $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../images/" . $image
        );
    }

    $stmt = $conn->prepare(
        "UPDATE products
         SET name = ?, price = ?, description = ?, image = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $name,
        $price,
        $description,
        $image,
        $id
    ]);

    $message = "Product updated successfully!";

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
}

.container{
    width:50%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input,
textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:4px;
}

textarea{
    height:120px;
}

img{
    margin-top:10px;
    width:150px;
    height:150px;
    object-fit:contain;
}

button{
    margin-top:20px;
    padding:12px;
    width:100%;
    border:none;
    background:#28a745;
    color:white;
    border-radius:4px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}

.success{
    color:green;
    text-align:center;
    font-weight:bold;
}

.back{
    display:block;
    text-align:center;
    margin-top:20px;
}

</style>
</head>
<body>

<div class="container">

    <h2>Edit Product</h2>

    <?php if(!empty($message)): ?>
        <p class="success"><?= $message; ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($product['name']); ?>"
            required>

        <label>Price</label>
        <input
            type="number"
            step="0.01"
            name="price"
            value="<?= $product['price']; ?>"
            required>

        <label>Description</label>
        <textarea
            name="description"
            required><?= htmlspecialchars($product['description']); ?></textarea>

        <label>Current Image</label>

        <?php if(!empty($product['image'])): ?>

            <img
                src="../images/<?= htmlspecialchars($product['image']); ?>"
                alt="Product Image">

        <?php endif; ?>

        <label>Change Image (Optional)</label>
        <input
            type="file"
            name="image">

        <button
            type="submit"
            name="update_product">
            Update Product
        </button>

    </form>

    <a href="manage_products.php" class="back">
        Back to Manage Products
    </a>

</div>

</body>
</html>