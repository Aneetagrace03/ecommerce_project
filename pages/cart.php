```php
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];

/* ADD TO CART */
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare(
        "SELECT * FROM cart
         WHERE user_id = ? AND product_id = ?"
    );

    $stmt->execute([$user_id, $product_id]);

    if ($stmt->rowCount() > 0) {

        $stmt = $conn->prepare(
            "UPDATE cart
             SET quantity = quantity + 1
             WHERE user_id = ? AND product_id = ?"
        );

        $stmt->execute([$user_id, $product_id]);

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO cart (user_id, product_id, quantity)
             VALUES (?, ?, 1)"
        );

        $stmt->execute([$user_id, $product_id]);
    }

    header("Location: cart.php");
    exit();
}

/* UPDATE QUANTITY */
if (isset($_POST['update_quantity'])) {

    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $conn->prepare(
        "UPDATE cart
         SET quantity = ?
         WHERE user_id = ? AND product_id = ?"
    );

    $stmt->execute([$quantity, $user_id, $product_id]);
}

/* REMOVE ITEM */
if (isset($_POST['remove_from_cart'])) {

    $cart_id = $_POST['cart_id'];

    $stmt = $conn->prepare(
        "DELETE FROM cart
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([$cart_id, $user_id]);
}

/* FETCH CART ITEMS */
$stmt = $conn->prepare(
    "SELECT
        cart.id AS cart_id,
        cart.product_id,
        products.name,
        products.price,
        cart.quantity
     FROM cart
     JOIN products ON cart.product_id = products.id
     WHERE cart.user_id = ?"
);

$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_cost = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    margin:0;
}

.cart-container{
    max-width:900px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
}

input[type="number"]{
    width:60px;
    padding:5px;
}

button{
    padding:8px 12px;
    border:none;
    border-radius:4px;
    cursor:pointer;
}

.update-btn{
    background:#28a745;
    color:white;
}

.remove-btn{
    background:#dc3545;
    color:white;
}

.total{
    margin-top:20px;
    font-size:20px;
    font-weight:bold;
    text-align:right;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="cart-container">

    <h2>My Cart</h2>

    <?php if(empty($cart_items)): ?>

        <p>Your cart is empty.</p>

    <?php else: ?>

        <table>

            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Actions</th>
            </tr>

            <?php foreach($cart_items as $item): ?>

                <?php
                $subtotal = $item['price'] * $item['quantity'];
                $total_cost += $subtotal;
                ?>

                <tr>

                    <td><?= htmlspecialchars($item['name']); ?></td>

                    <td>₹<?= number_format($item['price'],2); ?></td>

                    <td>
                        <form method="POST">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= $item['product_id']; ?>">

                            <input
                                type="number"
                                name="quantity"
                                value="<?= $item['quantity']; ?>"
                                min="1">

                            <button
                                type="submit"
                                name="update_quantity"
                                class="update-btn">
                                Update
                            </button>

                        </form>
                    </td>

                    <td>
                        ₹<?= number_format($subtotal,2); ?>
                    </td>

                    <td>
                        <form method="POST">

                            <input
                                type="hidden"
                                name="cart_id"
                                value="<?= $item['cart_id']; ?>">

                            <button
                                type="submit"
                                name="remove_from_cart"
                                class="remove-btn">
                                Remove
                            </button>

                        </form>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <div class="total">
            Total: ₹<?= number_format($total_cost,2); ?>
        </div>

    <?php endif; ?>

    <a href="index.php" class="back-btn">
        Continue Shopping
    </a>

</div>

</body>
</html>
```
