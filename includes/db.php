<?php

$host = 'localhost';
$dbname = 'ecommerce';
$user = 'root';
$password = '';

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );

    echo "Connected!";
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>