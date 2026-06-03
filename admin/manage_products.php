```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "Manage Products Page Loaded <br><br>";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Fetch all products
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f7fa;
    margin:0;
}

.container{
    width:80%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#333;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:left;
}

th{
    background:#28a745;
    color:white;
}

td img{
    width:60px;
    height:60px;
    object-fit:contain;
}

.actions a{
    text-decoration:none;
    padding:6px 10px;
    margin-right:5px;
    border-radius:4px;
    color:white;
}

.edit-btn{
    background:#007bff;
}

.delete-btn{
    background:#dc3545;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#6c757d;
    color:white;
    text-decoration:none;
    border-radius:4px;
}
</style>

</head>
<body>

<div class="container">

    <h2>Manage Products</h2>

    <?php if(empty($products)): ?>

        <p>No products found.</p>

    <?php else: ?>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>

            <?php foreach($products as $product): ?>

            <tr>

                <td><?= $product['id']; ?></td>

                <td><?= htmlspecialchars($product['name']); ?></td>

                <td>₹<?= number_format($product['price'],2); ?></td>

                <td><?= htmlspecialchars($product['description']); ?></td>

                <td>

                    <?php if(!empty($product['image'])): ?>

                        <img
                        src="../images/<?= htmlspecialchars($product['image']); ?>"
                        alt="<?= htmlspecialchars($product['name']); ?>">

                    <?php else: ?>

                        No Image

                    <?php endif; ?>

                </td>

                <td class="actions">

                    <a
                    href="edit_product.php?id=<?= $product['id']; ?>"
                    class="edit-btn">
                    Edit
                    </a>

                    <a
                    href="delete_product.php?id=<?= $product['id']; ?>"
                    class="delete-btn"
                    onclick="return confirm('Are you sure you want to delete this product?');">
                    Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>
```
