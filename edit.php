<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE shop_products SET productName = ?, price = ? WHERE productID = ?');
    $stmt->execute([$_POST['productName'], $_POST['price'], $_GET['id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM shop_products WHERE productID = ?');
$stmt->execute([$_GET['id']]);
$book = $stmt->fetch();
?>
<form method="post">
    <input type="text" name="productName" value="<?= htmlspecialchars($book['productName']) ?>" required>
    <input type="number" name="price" value="<?= htmlspecialchars($book['price']) ?>" required>
    <button type="submit">Save</button>
</form>