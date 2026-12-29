<?php
require 'connect.php';
$books = $pdo->query('SELECT * FROM shop_products')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Shop</h1>
    <a href="add.php">Add a Product</a>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>productID: <?= htmlspecialchars($book['productID']) ?></p>
                <p>productName: <?= htmlspecialchars($book['productName']) ?></p>
                <p>price: <?= htmlspecialchars($book['price']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($book['productID']) ?>">Edit</a>

                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($book['productID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>