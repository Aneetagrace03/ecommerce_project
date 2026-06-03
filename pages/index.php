```php
<?php
session_start();
include('../includes/db.php');

// Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Fetch products
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Store</title>

<style>
body{
    font-family:Arial,sans-serif;
    margin:0;
    background:#f4f4f4;
}

header{
    background:#007bff;
    color:white;
    padding:15px;
}

.header-container{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

nav a{
    color:white;
    text-decoration:none;
    margin-right:15px;
    font-weight:bold;
}

.logout-button{
    padding:8px 12px;
    cursor:pointer;
}

.main-container{
    padding:20px;
}

.product-list{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.product{
    background:white;
    border:1px solid #ddd;
    padding:15px;
    width:250px;
    text-align:center;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.product-image{
    width:200px;
    height:200px;
    object-fit:contain;
}

.add-to-cart-button{
    background:#28a745;
    color:white;
    border:none;
    padding:10px 15px;
    cursor:pointer;
    border-radius:5px;
    margin-top:10px;
}

.add-to-cart-button:hover{
    background:#218838;
}

footer{
    text-align:center;
    padding:15px;
    background:#222;
    color:white;
    margin-top:20px;
}
</style>
</head>

<body>

<header>
    <div class="header-container">
        <h1>Welcome to Our Store</h1>

        <nav>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

            <form method="POST" style="display:inline;">
                <button type="submit" name="logout" class="logout-button">
                    Logout
                </button>
            </form>
        </nav>
    </div>
</header>

<div class="main-container">

    <h2>Products</h2>

    <div class="product-list">

    <?php if(empty($products)): ?>

        <p>No products available.</p>

    <?php else: ?>

        <?php foreach($products as $product): ?>

            <div class="product">

                <h3><?= htmlspecialchars($product['name']); ?></h3>

                <p>
                    Price: ₹<?= number_format($product['price'],2); ?>
                </p>

                <p>
                    <?= htmlspecialchars($product['description']); ?>
                </p>

                <?php if(!empty($product['image'])): ?>

                    <img
                        src="../images/<?= htmlspecialchars($product['image']); ?>"
                        alt="<?= htmlspecialchars($product['name']); ?>"
                        class="product-image">

                <?php endif; ?>

                <form method="POST" action="cart.php">

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= $product['id']; ?>">

                    <button
                        type="submit"
                        name="add_to_cart"
                        class="add-to-cart-button">
                        Add to Cart
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    </div>

</div>

<footer>
    <p>&copy; <?= date('Y'); ?> Online Store. All rights reserved.</p>
</footer>

</body>
</html>
```
