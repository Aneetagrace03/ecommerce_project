<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
body{
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin:0;
    padding:0;
}

.container{
    width:60%;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#333;
}

nav{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
    margin-top:30px;
}

nav a{
    text-decoration:none;
    padding:12px 25px;
    background:#4CAF50;
    color:white;
    border-radius:4px;
    font-size:16px;
}

nav a:hover{
    background:#45a049;
}

.logout{
    background:#f44336;
}

.logout:hover{
    background:#d32f2f;
}

footer{
    text-align:center;
    margin-top:50px;
    color:#777;
}
</style>

</head>
<body>

<div class="container">

    <h2>Admin Dashboard</h2>

    <nav>
        <a href="add_product.php">Add Product</a>

        <a href="manage_products.php">Manage Products</a>

        <a href="logout.php" class="logout">Logout</a>
    </nav>

</div>

<footer>
    <p>
        &copy; <?php echo date("Y"); ?> Admin Dashboard
    </p>
</footer>

</body>
</html>