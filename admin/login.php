```php
<?php
include '../includes/db.php';
session_start();

$message = '';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users
         WHERE email = ? AND role = 'admin'"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['admin_id'] = $user['id'];

        header("Location: dashboard.php");
        exit();

    } else {

        $message = "Invalid credentials or not an admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f4f7fa;
}

.login-container{
    max-width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:#28a745;
    color:white;
    border:none;
}

.error{
    color:red;
    text-align:center;
}
</style>

</head>
<body>

<div class="login-container">

    <h2>Admin Login</h2>

    <?php if($message): ?>
        <p class="error"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email"
            required>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>
```
