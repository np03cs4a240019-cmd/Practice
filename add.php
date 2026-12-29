<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO shop_products (productName, price) VALUES (?, ?)');
    $stmt->execute([$_POST['productName'], $_POST['price']]);
    header('Location: index.php');
    exit;
}
?>
<form method="post">
    <input type="text" name="productName" placeholder="productName" required>
    <input type="number" name="price" placeholder="price" required>
    <button type="submit">Add</button>
</form>