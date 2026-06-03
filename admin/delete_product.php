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

// Get product image before deleting
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

// Delete image file (optional)
if (!empty($product['image'])) {

    $imagePath = "../images/" . $product['image'];

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete product from database
$stmt = $conn->prepare(
    "DELETE FROM products WHERE id = ?"
);

$stmt->execute([$id]);

header("Location: manage_products.php");
exit();
?>