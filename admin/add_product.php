<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$message = "";

if (isset($_POST['add_product'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $image = basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../images/" . $image
        );
    }

    $stmt = $conn->prepare(
        "INSERT INTO products (name, price, description, image)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $name,
        $price,
        $description,
        $image
    ]);

    $message = "Product added successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
}

.container{
    width:50%;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

form{
    display:flex;
    flex-direction:column;
}

label{
    margin-bottom:5px;
    font-weight:bold;
}

input,
textarea{
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:4px;
}

textarea{
    height:120px;
}

button{
    background:#28a745;
    color:white;
    border:none;
    padding:12px;
    border-radius:4px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}

.success{
    text-align:center;
    color:green;
    margin-bottom:15px;
    font-weight:bold;
}

.back-link{
    text-align:center;
    margin-top:20px;
}

.back-link a{
    text-decoration:none;
    color:#007bff;
}

</style>
</head>
<body>

<div class="container">

    <h2>Add Product</h2>

    <?php if(!empty($message)): ?>
        <p class="success">
            <?= $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input
            type="text"
            name="name"
            required>

        <label>Price</label>
        <input
            type="number"
            step="0.01"
            name="price"
            required>

        <label>Description</label>
        <textarea
            name="description"
            required></textarea>

        <label>Product Image</label>
        <input
            type="file"
            name="image"
            accept="image/*"
            required>

        <button
            type="submit"
            name="add_product">
            Add Product
        </button>

    </form>

    <div class="back-link">
        <a href="manage_products.php">
            Back to Manage Products
        </a>
    </div>

</div>

</body>
</html>